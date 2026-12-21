/**
 * ForumKit 前端交互
 */
( function () {
	'use strict';

	var cfg = window.forumkit || {};
	var i18n = cfg.i18n || {};

	/**
	 * AJAX 请求封装
	 */
	function request( action, data ) {
		return new Promise( function ( resolve, reject ) {
			if ( ! cfg.ajaxUrl ) {
				reject( new Error( 'no ajax url' ) );
				return;
			}

			var body = new FormData();
			body.append( 'action', action );
			body.append( 'nonce', cfg.nonce || '' );

			Object.keys( data || {} ).forEach( function ( key ) {
				body.append( key, data[ key ] );
			} );

			fetch( cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: body
			} )
				.then( function ( res ) {
					return res.json();
				} )
				.then( function ( json ) {
					if ( json && json.success ) {
						resolve( json.data );
					} else {
						reject( new Error( ( json && json.data && json.data.message ) || i18n.error || 'error' ) );
					}
				} )
				.catch( function ( err ) {
					reject( err );
				} );
		} );
	}

	/**
	 * 简单提示
	 */
	function toast( message, type ) {
		var box = document.createElement( 'div' );
		box.className = 'fk-toast' + ( type === 'error' ? ' is-error' : '' );
		box.textContent = message;
		document.body.appendChild( box );

		setTimeout( function () {
			box.classList.add( 'is-out' );
			setTimeout( function () {
				box.remove();
			}, 300 );
		}, 2600 );
	}

	/**
	 * 在文本框选区插入内容
	 */
	function wrapText( textarea, wrap, prefix ) {
		var start = textarea.selectionStart;
		var end = textarea.selectionEnd;
		var value = textarea.value;
		var selected = value.substring( start, end );

		var head = prefix ? prefix : '';
		var text = selected || ( prefix ? '' : '文字' );

		textarea.value = value.substring( 0, start ) + head + wrap + text + wrap + value.substring( end );
		textarea.focus();

		var newStart = start + head.length + wrap.length;
		textarea.setSelectionRange( newStart, newStart + text.length );
	}

	document.addEventListener( 'click', function ( e ) {
		var target = e.target;

		/* ---- 编辑器工具栏 ---- */
		if ( target.classList.contains( 'fk-tool' ) ) {
			var form = target.closest( '.fk-reply-form' );
			var textarea = form ? form.querySelector( 'textarea' ) : null;
			if ( textarea ) {
				wrapText( textarea, target.getAttribute( 'data-wrap' ) || '', target.getAttribute( 'data-prefix' ) );
			}
			return;
		}

		/* ---- 点赞 ---- */
		if ( target.closest( '.fk-like-btn' ) ) {
			var likeBtn = target.closest( '.fk-like-btn' );
			var postId = likeBtn.getAttribute( 'data-post-id' );

			request( 'fk_toggle_like', { post_id: postId } )
				.then( function ( data ) {
					likeBtn.classList.toggle( 'is-liked', !! data.liked );
					var counter = likeBtn.querySelector( '.fk-like-count' );
					if ( counter ) {
						counter.textContent = data.count;
					}
				} )
				.catch( function ( err ) {
					toast( err.message || i18n.error, 'error' );
				} );
			return;
		}

		/* ---- 引用 ---- */
		if ( target.closest( '.fk-quote-btn' ) ) {
			var quoteBtn = target.closest( '.fk-quote-btn' );
			var qid = quoteBtn.getAttribute( 'data-post-id' );
			var user = quoteBtn.getAttribute( 'data-user' ) || '';
			var source = document.getElementById( 'post-' + qid );
			var box = document.getElementById( 'fk-reply-box' );

			if ( ! source || ! box ) {
				return;
			}

			var contentEl = source.querySelector( '.fk-post-content' );
			var quoteText = contentEl ? contentEl.innerText.trim() : '';
			var snippet = quoteText.length > 200 ? quoteText.substring( 0, 200 ) + '…' : quoteText;

			var target2 = document.getElementById( 'fk-quote-target' );
			if ( target2 ) {
				target2.textContent = '@' + user + '：' + snippet;
				target2.style.display = 'block';
			}

			var replyBox = document.getElementById( 'fk-reply-content' );
			if ( replyBox ) {
				replyBox.value = '@' + user + ' ' + replyBox.value;
				replyBox.focus();
				box.scrollIntoView( { behavior: 'smooth', block: 'center' } );
			}
			return;
		}

		/* ---- 关注主题 ---- */
		if ( target.closest( '.fk-follow-btn' ) ) {
			var followBtn = target.closest( '.fk-follow-btn' );
			var topicId = followBtn.getAttribute( 'data-topic-id' );

			request( 'fk_toggle_follow', { topic_id: topicId } )
				.then( function ( data ) {
					followBtn.classList.toggle( 'is-following', !! data.following );
					followBtn.textContent = data.following ? '✓ 已关注' : '☆ 关注主题';
					toast( data.message );
				} )
				.catch( function ( err ) {
					toast( err.message || i18n.error, 'error' );
				} );
			return;
		}

		/* ---- 进入编辑 ---- */
		if ( target.closest( '.fk-edit-btn' ) ) {
			var editBtn = target.closest( '.fk-edit-btn' );
			var editId = editBtn.getAttribute( 'data-post-id' );
			var panel = document.getElementById( 'fk-edit-' + editId );
			var contentBlock = document.getElementById( 'post-' + editId ).querySelector( '.fk-post-content' );

			if ( panel ) {
				panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
			}
			if ( contentBlock ) {
				contentBlock.style.display = panel && panel.style.display === 'block' ? 'none' : '';
			}
			return;
		}

		/* ---- 取消编辑 ---- */
		if ( target.closest( '.fk-edit-cancel' ) ) {
			var cancelBtn = target.closest( '.fk-edit-cancel' );
			var cancelPanel = cancelBtn.closest( '.fk-post-edit-form' );
			if ( cancelPanel ) {
				cancelPanel.style.display = 'none';
				var postWrap = cancelPanel.closest( '.fk-post' );
				if ( postWrap ) {
					var body = postWrap.querySelector( '.fk-post-content' );
					if ( body ) {
						body.style.display = '';
					}
				}
			}
			return;
		}

		/* ---- 保存编辑 ---- */
		if ( target.closest( '.fk-edit-save' ) ) {
			var saveBtn = target.closest( '.fk-edit-save' );
			var saveId = saveBtn.getAttribute( 'data-post-id' );
			var textarea = saveBtn.closest( '.fk-post-edit-form' ).querySelector( '.fk-edit-textarea' );

			request( 'fk_edit_post', { post_id: saveId, content: textarea.value } )
				.then( function ( data ) {
					var post = document.getElementById( 'post-' + saveId );
					var content = post ? post.querySelector( '.fk-post-content' ) : null;
					if ( content ) {
						content.innerHTML = data.html;
						content.style.display = '';
					}
					var panel = document.getElementById( 'fk-edit-' + saveId );
					if ( panel ) {
						panel.style.display = 'none';
					}
					toast( data.message );
				} )
				.catch( function ( err ) {
					toast( err.message || i18n.error, 'error' );
				} );
			return;
		}

		/* ---- 删除 ---- */
		if ( target.closest( '.fk-delete-btn' ) ) {
			var delBtn = target.closest( '.fk-delete-btn' );
			var delId = delBtn.getAttribute( 'data-post-id' );
			var confirmMsg = delBtn.getAttribute( 'data-confirm' ) || i18n.confirmDelete;

			if ( ! window.confirm( confirmMsg ) ) {
				return;
			}

			request( 'fk_delete_post', { post_id: delId } )
				.then( function ( data ) {
					var post = document.getElementById( 'post-' + delId );
					if ( post ) {
						post.remove();
					}
					toast( data.message );
				} )
				.catch( function ( err ) {
					toast( err.message || i18n.error, 'error' );
				} );
		}
	} );

	/**
	 * 回复表单：AJAX 提交，失败回退到普通表单
	 */
	document.addEventListener( 'submit', function ( e ) {
		var form = e.target;

		if ( ! form.classList.contains( 'fk-reply-form' ) ) {
			return;
		}

		if ( ! window.fetch ) {
			return;
		}

		e.preventDefault();

		var submitBtn = form.querySelector( 'button[type="submit"]' );
		var original = submitBtn ? submitBtn.textContent : '';

		if ( submitBtn ) {
			submitBtn.disabled = true;
			submitBtn.textContent = i18n.posting || '发送中…';
		}

		var payload = {
			topic_id: form.querySelector( '[name="topic_id"]' ).value,
			parent_id: form.querySelector( '[name="parent_id"]' ).value,
			content: form.querySelector( '[name="reply_content"]' ).value
		};

		request( 'fk_create_reply', payload )
			.then( function ( data ) {
				var posts = document.getElementById( 'fk-replies' ) || document.getElementById( 'fk-posts' );
				if ( posts && data.post ) {
					posts.insertAdjacentHTML( 'beforeend', data.post );
					var newPost = posts.lastElementChild;
					if ( newPost ) {
						newPost.scrollIntoView( { behavior: 'smooth', block: 'center' } );
					}
				}

				form.querySelector( '[name="reply_content"]' ).value = '';
				var quoteTarget = document.getElementById( 'fk-quote-target' );
				if ( quoteTarget ) {
					quoteTarget.style.display = 'none';
					quoteTarget.textContent = '';
				}

				toast( data.message );
			} )
			.catch( function ( err ) {
				toast( err.message || i18n.error, 'error' );
			} )
			.finally( function () {
				if ( submitBtn ) {
					submitBtn.disabled = false;
					submitBtn.textContent = original;
				}
			} );
	} );

	/**
	 * 注入 toast 样式
	 */
	var style = document.createElement( 'style' );
	style.textContent =
		'.fk-toast{position:fixed;left:50%;bottom:32px;transform:translateX(-50%);background:#1f2328;color:#fff;padding:10px 20px;border-radius:999px;font-size:14px;z-index:99999;opacity:0;transition:opacity .25s,transform .25s;box-shadow:0 8px 24px rgba(0,0,0,.25)}' +
		'.fk-toast.is-visible{opacity:1;transform:translateX(-50%) translateY(-6px)}' +
		'.fk-toast.is-out{opacity:0;transform:translateX(-50%) translateY(6px)}' +
		'.fk-toast.is-error{background:#d93025}';
	document.head.appendChild( style );
} )();
