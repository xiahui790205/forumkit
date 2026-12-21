<?php
/**
 * 轻量 Markdown 渲染器。
 *
 * 支持：标题、加粗、斜体、删除线、行内代码、代码块、引用、无序/有序列表、
 *       链接、图片、水平分割线、@提及。
 *
 * 设计原则：先转义原始 HTML，再按行解析 Markdown，
 * 保证用户无法注入任意标签或属性。
 *
 * @package ForumKit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Markdown 格式化。
 */
class FK_Markdown {

	/**
	 * 渲染 Markdown 为安全 HTML。
	 *
	 * @param string $text 原始文本。
	 * @return string
	 */
	public static function render( $text ) {
		$text = (string) $text;
		if ( '' === trim( $text ) ) {
			return '';
		}

		// 先统一换行并转义 HTML，防止注入。
		$text = str_replace( array( "\r\n", "\r" ), "\n", $text );
		$text = htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );

		$lines  = explode( "\n", $text );
		$output = array();
		$list   = null;   // 'ul' | 'ol'
		$code   = false;  // 是否在代码块内
		$quote  = array(); // 引用行缓冲

		// 段落缓冲：连续普通文本行累积在一起。
		$para = array();

		/**
		 * 输出段落缓冲。
		 */
		$flush_para = static function () use ( &$para, &$output ) {
			if ( ! $para ) {
				return;
			}
			$output[] = '<p>' . implode( '<br />', $para ) . '</p>';
			$para     = array();
		};

		foreach ( $lines as $line ) {
			/* ---- 代码块 ---- */
			if ( preg_match( '/^\s*```/', $line ) ) {
				$flush_para();
				if ( $code ) {
					$output[] = '<pre><code>' . implode( "\n", $quote ) . '</code></pre>';
					$quote    = array();
					$code     = false;
				} else {
					$code  = true;
					$quote = array();
				}
				continue;
			}

			if ( $code ) {
				$quote[] = $line;
				continue;
			}

			/* ---- 空行：结束列表与引用 ---- */
			if ( '' === trim( $line ) ) {
				$flush_para();
				if ( $list ) {
					$output[] = "</{$list}>";
					$list     = null;
				}
				if ( $quote ) {
					$output[] = '<blockquote>' . implode( "<br />", $quote ) . '</blockquote>';
					$quote    = array();
				}
				continue;
			}

			/* ---- 引用 ---- */
			if ( preg_match( '/^\s*&gt;\s?(.*)$/', $line, $m ) ) {
				$flush_para();
				if ( $list ) {
					$output[] = "</{$list}>";
					$list     = null;
				}
				$quote[] = self::inline( $m[1] );
				continue;
			}

			/* ---- 列表 ---- */
			if ( preg_match( '/^\s*[-*+]\s+(.*)$/', $line, $m ) ) {
				$flush_para();
				if ( 'ol' === $list ) {
					$output[] = '</ol>';
					$list     = 'ul';
					$output[] = '<ul>';
				} elseif ( 'ul' !== $list ) {
					$list     = 'ul';
					$output[] = '<ul>';
				}
				$output[] = '<li>' . self::inline( $m[1] ) . '</li>';
				continue;
			}

			if ( preg_match( '/^\s*\d+[.)]\s+(.*)$/', $line, $m ) ) {
				$flush_para();
				if ( 'ul' === $list ) {
					$output[] = '</ul>';
					$list     = 'ol';
					$output[] = '<ol>';
				} elseif ( 'ol' !== $list ) {
					$list     = 'ol';
					$output[] = '<ol>';
				}
				$output[] = '<li>' . self::inline( $m[1] ) . '</li>';
				continue;
			}

			/* ---- 结束列表 / 引用 ---- */
			if ( $list ) {
				$flush_para();
				$output[] = "</{$list}>";
				$list     = null;
			}
			if ( $quote ) {
				$flush_para();
				$output[] = '<blockquote>' . implode( "<br />", $quote ) . '</blockquote>';
				$quote    = array();
			}

			/* ---- 标题 ---- */
			if ( preg_match( '/^(#{1,6})\s+(.*)$/', $line, $m ) ) {
				$flush_para();
				$level = min( 6, strlen( $m[1] ) + 2 ); // h1->h3
				$output[] = "<h{$level}>" . self::inline( $m[2] ) . "</h{$level}>";
				continue;
			}

			/* ---- 水平线 ---- */
			if ( preg_match( '/^\s*([-*_])\s*\1\s*\1[\s\-*_]*$/', $line ) ) {
				$flush_para();
				$output[] = '<hr />';
				continue;
			}

			/* ---- 普通段落行 ---- */
			$para[] = self::inline( $line );
		}

		// 收尾。
		$flush_para();
		if ( $code && $quote ) {
			$output[] = '<pre><code>' . implode( "\n", $quote ) . '</code></pre>';
		}
		if ( $list ) {
			$output[] = "</{$list}>";
		}
		if ( $quote ) {
			$output[] = '<blockquote>' . implode( "<br />", $quote ) . '</blockquote>';
		}

		return implode( "\n", $output );
	}

	/**
	 * 行内语法处理。
	 *
	 * @param string $text 已转义的文本。
	 * @return string
	 */
	private static function inline( $text ) {
		// 提取行内代码，避免其内容被其他规则改写。
		$codes = array();
		$text  = preg_replace_callback(
			'/`([^`]+)`/u',
			static function ( $m ) use ( &$codes ) {
				$key          = "\x00CODE" . count( $codes ) . "\x00";
				$codes[ $key ] = '<code>' . $m[1] . '</code>';
				return $key;
			},
			$text
		);

		// 图片 ![alt](url)
		$text = preg_replace_callback(
			'/!\[([^\]]*)\]\(([^)\s]+)\)/u',
			static function ( $m ) {
				$url = self::safe_url( $m[2] );
				if ( ! $url ) {
					return $m[0];
				}
				return '<img src="' . esc_attr( $url ) . '" alt="' . esc_attr( $m[1] ) . '" loading="lazy" />';
			},
			$text
		);

		// 链接 [text](url)
		$text = preg_replace_callback(
			'/\[([^\]]*)\]\(([^)\s]+)\)/u',
			static function ( $m ) {
				$url = self::safe_url( $m[2] );
				if ( ! $url ) {
					return $m[0];
				}
				return '<a href="' . esc_attr( $url ) . '" rel="nofollow noopener ugc" target="_blank">' . $m[1] . '</a>';
			},
			$text
		);

		// 裸链接。
		$text = preg_replace_callback(
			'#(?<!["\'>])\bhttps?://[^\s<>"\']+#u',
			static function ( $m ) {
				$url = self::safe_url( $m[0] );
				if ( ! $url ) {
					return $m[0];
				}
				return '<a href="' . esc_attr( $url ) . '" rel="nofollow noopener ugc" target="_blank">' . $m[0] . '</a>';
			},
			$text
		);

		// 加粗 **text** 或 __text__
		$text = preg_replace( '/\*\*([^*\n]+)\*\*/u', '<strong>$1</strong>', $text );
		$text = preg_replace( '/(?<![\w])__([^_\n]+)__(?![\w])/u', '<strong>$1</strong>', $text );

		// 斜体 *text* 或 _text_
		$text = preg_replace( '/(?<![\w*])\*([^*\n]+)\*(?![\w*])/u', '<em>$1</em>', $text );
		$text = preg_replace( '/(?<![\w_])_([^_\n]+)_(?![\w_])/u', '<em>$1</em>', $text );

		// 删除线 ~~text~~
		$text = preg_replace( '/~~([^~\n]+)~~/u', '<del>$1</del>', $text );

		// 恢复行内代码。
		if ( $codes ) {
			$text = strtr( $text, $codes );
		}

		return $text;
	}

	/**
	 * 校验并规范化 URL，只允许 http/https/mailto 与站内相对路径。
	 *
	 * @param string $url 原始 URL。
	 * @return string 空字符串表示拒绝。
	 */
	private static function safe_url( $url ) {
		$url = trim( $url );
		if ( '' === $url ) {
			return '';
		}

		// 站内相对链接。
		if ( '/' === substr( $url, 0, 1 ) && '/' !== substr( $url, 0, 2 ) ) {
			return esc_url_raw( $url );
		}

		$scheme = strtolower( (string) wp_parse_url( $url, PHP_URL_SCHEME ) );

		if ( 'http' === $scheme || 'https' === $scheme || 'mailto' === $scheme ) {
			return esc_url_raw( $url );
		}

		return '';
	}
}
