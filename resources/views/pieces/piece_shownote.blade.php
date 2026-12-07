<script>
	// data objects
	window['d_config'] = {};
	window['noteData'] = {};
	window['last_note_text'] = 'nothing yet';
	window['is_local_feed'] = false;

	function escapeHtml(text) {
		// Helper to escape HTML to prevent XSS in text/code modes
		const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
		return text.replace(/[&<>"']/g, m => map[m]);
	}

	function openNoteModal(data) {
		// 1. Populate Header & Meta
		document.getElementById('noteModalTitle').textContent = data.title;

		const date = new Date(data.created_at);
		document.getElementById('noteDate').textContent = date.toLocaleDateString('en-US', {
			year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'
		});

		document.getElementById('noteLikes').textContent = data.likes_count;
		document.getElementById('noteDislikes').textContent = data.dislikes_count;
		document.getElementById('noteComments').textContent = data.comments_count;

		// 2. Populate Tags (Filter out empty strings)
		const tagsContainer = document.getElementById('noteTags');
		tagsContainer.innerHTML = '';
		const validTags = data.tags.filter(tag => tag.trim() !== '');
		if (validTags.length > 0) {
			validTags.forEach(tag => {
				const badge = document.createElement('span');
				badge.className = 'badge badge-secondary mr-1 mb-1';
				badge.textContent = tag;
				tagsContainer.appendChild(badge);
			});
		}

		// 3. Render Content based on Doctype
		const contentArea = document.getElementById('noteContentArea');
		contentArea.innerHTML = ''; // Clear previous content

		if (data.doctype === 'markdown') {
			// MARKDOWN: Use marked.js
			const mdDiv = document.createElement('div');
			mdDiv.className = 'note-markdown-content';
			// Note: marked.parse is the modern standard. If using an older version, use marked(data.body)
			mdDiv.innerHTML = marked.parse(data.body);
			contentArea.appendChild(mdDiv);

		} else if (data.doctype === 'code') {
			// CODE: Display as code block with copy button
			const wrapper = document.createElement('div');
			wrapper.className = 'note-code-wrapper';

			const copyBtn = document.createElement('button');
			copyBtn.className = 'mybtn sm outline w3-display-topright';
			copyBtn.style.cssText = "top: 12px;right: 12px;";
			copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy';
			copyBtn.onclick = () => {
				copy_last_note(data.body, copyBtn);
			};

			const pre = document.createElement('pre');
			const code = document.createElement('code');
			code.className = 'note-code-content';
			code.textContent = data.body.replaceAll('\t','&nbsp&nbsp'); // textContent automatically escapes HTML and preserves whitespace

			pre.appendChild(code);
			wrapper.appendChild(copyBtn);
			wrapper.appendChild(pre);
			contentArea.appendChild(wrapper);

		} else {
			// TEXT: Plain text, but preserve formatting (\n, \t)
			const textDiv = document.createElement('div');
			textDiv.className = 'note-text-content';
			textDiv.textContent = data.body; // textContent preserves \n and \t visually when combined with CSS white-space: pre-wrap
			contentArea.appendChild(textDiv);
		}

		last_note_text = data.body;

		// 4. Show Modal
		$('#noteModal').modal('show');
	}

	// utils
		function copy_last_note(text, btn) {
			// Robust Copy to Clipboard function since copytext is buggy now
			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(text).then(() => {
					if(btn) showCopySuccess(btn);
				});
			} else {
				// Fallback for older browsers or non-secure contexts (HTTP)
				try {
					const textArea = document.createElement("textarea");
					textArea.value = text;
					textArea.style.position = "fixed";
					textArea.style.left = "-9999px";
					document.body.appendChild(textArea);
					textArea.select();

					document.execCommand('copy');
					if(btn) showCopySuccess(btn);
				} catch (err) {
					console.error('Failed to copy text', err);
				}

				document.body.removeChild(textArea);
			}
		}

		function showCopySuccess(btn) {
			const originalHTML = btn.innerHTML;
			btn.classList.add('text-success')
			btn.innerHTML = '<i class="fas fa-check text-success"></i> Copied!';
			btn.classList.add('border-success');

			setTimeout(() => {
				btn.innerHTML = originalHTML;
				btn.classList.remove('border-success');
				btn.classList.remove('text-success');
			}, 2000);
		}

		function genprofileimg(user) {
			let cur_user = user;
			let u_initials = user.name.split(" ").map(t => {return t.split("")[0];}).join("");
			let u_img = user.profile_image == undefined ?
					`https://ui-avatars.com/api/?name=${u_initials.split('').join('+')}&color=FFFFFF&background=${getRandomColor(false,true).toUpperCase().substr(1)}`
			: (cur_user.profile_processed ? cur_user.profile_image : `./media/profiles/${cur_user.profile_image}`);

			return u_img;
		}

	// note card ops
		window['note_click'] = (e,el) => {
			console.log(e);
			window['last_note_click_event'] = e;

			if(last_note_click_event.target.closest('.card-actions') != undefined){
				return;
			}
			if(last_note_click_event.target.closest('.interaction-stats') != undefined){
				return;
			}

			let thenote = last_fetched_notes[Number(el.dataset.myid)];
			register_view(Number(el.dataset.myid));
			openNoteModal(thenote);
			alert_info('showing note');
		}
		window['render_note'] = (dta,showtyp = 'public') => {
			alert_info('rendering data');

			let config = d_config;
			let f_notes = dta.data;
			let display_ui = document.querySelector(config.ui_display);
			let overview_ui = document.querySelector(config.ui_overview);

			last_fetched_notes = f_notes;

			if(dta.data.length == 0){
				display_ui.innerHTML = ui_load_instance.gen_empty_ui();
				return;
			}

			let outht = '';
			// overview_ui.innerHTML = mekDiv(mekBold('the Notes','h4'),'spacy-sm');

			f_notes.forEach((d,n) => {
				let t_ht;
				/*
					t_ht = `
						<div class="social-card">
							<div class="card-user-header">
								<div class="user-info-group">
									<img src="https://i.pravatar.cc/150?u=sarah" alt="Sarah Jenkins" class="user-avatar">
									<div class="user-details">
										<h4>Sarah Jenkins <i class="fas fa-check-circle verified-badge"></i></h4>
										<div class="user-stats">
											<span>142</span> notes • @sarahj_dev
										</div>
									</div>
								</div>
								<div class="card-actions">
									<button class="btn-sm btn-view-profile">View Profile</button>
									<button class="btn-sm btn-follow" onclick="toggleFollow(this)">Follow</button>
								</div>
							</div>

							<div class="note-content-area">
								<span class="note-category">Design Systems</span>
								<h3 class="note-heading">The Psychology of Dark Mode</h3>
								<p class="note-body">Dark mode isn't just about saving battery life. It's about reducing eye strain in low-light environments and creating a sense of depth. When designing for dark interfaces, remember that pure black (#000000) can cause smearing on OLED screens. Aim for dark grays like #121212.</p>
							</div>

							<div class="card-footer">
								<div class="timestamp">
									<i class="far fa-clock"></i> 2 hours ago
								</div>
								<div class="interaction-stats">
									<div class="stat-item" onclick="toggleLike(this)">
										<i class="far fa-heart"></i> <span>245</span>
									</div>
									<div class="stat-item">
										<i class="far fa-comment"></i> <span>12</span>
									</div>
									<div class="stat-item">
										<i class="fas fa-share-nodes"></i>
									</div>
								</div>
							</div>
						</div>
					`;
				*/

				b_text = d.body.length > 100 ? d.body.substr(0,100) + '...' : d.body;

				let mystate = privacy_state_atlas[d.privacy_state];
				let creator = d.creator;
				let views = d.views_count == null || d.views_count == undefined ? 0 : d.views_count;

				let headers = {
					'mine' : `<b class="privacy_state_btn t_${d.privacy_state}">${mekIcon(iconAtlas[mystate])} ${mystate}</b>`,
					'public' : creator == undefined ? '' : `
						<div class="user-info-card">
							<img src="${genprofileimg(creator)}" alt="${creator}" class="u-avatar" loading="lazy">
							<div class="u-details">
								<h4>${creator.name} <i class="fas fa-check-circle verified-badge w3-hide"></i></h4>
								<div class="user-stats">
									<span>${creator.mynotes_count}</span> ${plural('note',creator.mynotes_count)}
								</div>
							</div>
						</div>
						`,
				};
				let myheader = headers[showtyp];
				let optionsht = showtyp == 'mine' ? `
					<a class="dropdown-item" onclick="edit_note(${n})">Edit note</a>
					<a class="dropdown-item" onclick="set_privacy(${n})">Change privacy</a>
					<a class="dropdown-item w3-hide" data-subrole="view_profile">View Profile</a>
					<a class="dropdown-item w3-hide" data-subrole="follow_user">Follow</a>
				` : `
					<button class="mybtn w3-hide sm btn-follow" onclick="toggleFollow(this)">Follow</button>
				`;
				let actsht = showtyp == 'mine' ? `
					<div class="dropdown w3-hide">
						<div class="mybtn trans flowline gap-tn centerline" data-role="user-card" data-toggle="dropdown">
							<i class="fa fa-ellipsis-v"></i>
						</div>
						<div class="dropdown-menu dropdown-menu-right border panelbg2 modetxt themeround slide-down nopadding custom_drop sm mt-3" style="min-width: 180px;z-index:2">
							<div class="options">
								${optionsht}
							</div>
						</div>
					</div>
				` : `
					<div class="spacy-sm">
						${optionsht}
					</div>
				`;

				t_ht = `
					<div class="social-card slide-up" style="${mekstagger(100,n)}" onclick="note_click(event,this)" data-myid="${n}">
						<div class="card-actions w3-display-topright w3-hide_ border-bottom_">
							${actsht}
						</div>

						<div class="my-card-header border-bottom_ pb-2">
							${myheader}
						</div>

						<div class="note-content-area">
							<span class="note-category w3-hide">${d.title}</span>
							<h3 class="note-heading">${d.title}</h3>
							<p class="note-body">${b_text}</p>
						</div>

						<div class="my-card-footer">
							<div class="timestamp">
								<i class="far fa-clock"></i> ${formatDate0(d.created_at)}
							</div>
							<div class="interaction-stats">
								<div class="stat-item w3-hide_" onclick="toggleLike(this)">
									<i class="far fa-eye"></i> <span>${views}</span>
								</div>
								<div class="stat-item w3-hide" onclick="toggleLike(this)">
									<i class="far fa-heart"></i> <span>${d.likes_count}</span>
								</div>
								<div class="stat-item w3-hide">
									<i class="far fa-comment"></i> <span>${d.comments_count}</span>
								</div>
								<div class="stat-item w3-hide">
									<i class="fas fa-share"></i>
								</div>
							</div>
						</div>
					</div>
				`;

				outht += t_ht;
			});

			display_ui.innerHTML = outht;
		}
		window['register_view'] = (n) => {
			if(n >= last_fetched_notes.length || n < 0){
				return;
			}
			if(is_local_feed){
				return;
			}

			let note = last_fetched_notes[n];

			const send_msg = () => {
				pld = {};
				pld.post_id = note.id;

				if(cur_user != undefined){
					pld.user_id = cur_user.id;
				}

				window[fetch_bypass](routeAtlas['add_view'],pld,'POST').then((dta) => {
					responseHandler(dta, confirm_reciept, dta);
					// last_fetched_notes[n].view_registered = true;
					note.view_registered = true;
				})
				.catch((err) => {
					console.error(err);
				})
			}

			const confirm_reciept = (d) => {
				note = {
					...note,
					...d.sendme,
				};

				openNoteModal(note);

				// should return a note which can be swapped back into the notes registry
				alert_silent('view registered');
			}

			if(note.view_registered == false || note.view_registered == undefined){
				send_msg();
			}
		}
</script>
