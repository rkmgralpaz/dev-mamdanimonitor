(function () {


	tinymce.PluginManager.add('customs', function (editor) {

		editor.addButton('font_superscript', {
			icon: false,
			image: 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4KPCEtLSBHZW5lcmF0b3I6IEFkb2JlIElsbHVzdHJhdG9yIDI2LjMuMSwgU1ZHIEV4cG9ydCBQbHVnLUluIC4gU1ZHIFZlcnNpb246IDYuMDAgQnVpbGQgMCkgIC0tPgo8c3ZnIHZlcnNpb249IjEuMSIgaWQ9IkxheWVyXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4IgoJIHZpZXdCb3g9IjAgMCA1Ni42OSA1Ni42OSIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgNTYuNjkgNTYuNjk7IiB4bWw6c3BhY2U9InByZXNlcnZlIj4KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4KCS5zdDB7ZmlsbDojNDU0OTRDO30KPC9zdHlsZT4KPGc+Cgk8cGF0aCBjbGFzcz0ic3QwIiBkPSJNMjIuNjEsMTAuMjJoNi4wMWwxNC4yNSwzOC4yN2gtNS44M2wtMy45OC0xMS40NkgxNy41M2wtNC4yNSwxMS40Nkg3LjgzTDIyLjYxLDEwLjIyeiBNMzEuMzUsMzIuOEwyNS4zOSwxNS45CgkJTDE5LjA2LDMyLjhIMzEuMzV6Ii8+CjwvZz4KPGc+Cgk8cGF0aCBjbGFzcz0ic3QwIiBkPSJNNDUuMjgsNi43OGMtMC4zNi0wLjQzLTAuODgtMC42NS0xLjU1LTAuNjVjLTAuOTIsMC0xLjU1LDAuMzQtMS44OCwxLjAzYy0wLjE5LDAuNC0wLjMxLDEuMDMtMC4zNCwxLjloLTIuOTUKCQljMC4wNS0xLjMxLDAuMjktMi4zNywwLjcxLTMuMThjMC44MS0xLjU0LDIuMjUtMi4zMSw0LjMxLTIuMzFjMS42MywwLDIuOTMsMC40NSwzLjksMS4zNnMxLjQ1LDIuMSwxLjQ1LDMuNTkKCQljMCwxLjE0LTAuMzQsMi4xNi0xLjAyLDMuMDVjLTAuNDUsMC41OS0xLjE4LDEuMjUtMi4yLDEuOTdMNDQuNSwxNC40Yy0wLjc2LDAuNTQtMS4yOCwwLjkzLTEuNTYsMS4xN3MtMC41MiwwLjUyLTAuNzEsMC44NGg2Ljc0CgkJdjIuNjdIMzguMzhjMC4wMy0xLjExLDAuMjctMi4xMiwwLjcxLTMuMDNjMC40My0xLjAzLDEuNDYtMi4xMiwzLjA3LTMuMjdjMS40LTEsMi4zLTEuNzIsMi43Mi0yLjE1YzAuNjMtMC42NywwLjk1LTEuNDEsMC45NS0yLjIxCgkJQzQ1LjgzLDcuNzUsNDUuNjQsNy4yMSw0NS4yOCw2Ljc4eiIvPgo8L2c+Cjwvc3ZnPgo=',
			tooltip: 'Superscript',
			text: '',
			onclick: function () {
				editor.execCommand('mceToggleFormat', false, 'font_superscript');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('font_superscript', function (state) {
						btn.active(state);
					});
				});
			}
		});
		editor.addButton('font_subscript', {
			icon: false,
			image: 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4KPCEtLSBHZW5lcmF0b3I6IEFkb2JlIElsbHVzdHJhdG9yIDI2LjMuMSwgU1ZHIEV4cG9ydCBQbHVnLUluIC4gU1ZHIFZlcnNpb246IDYuMDAgQnVpbGQgMCkgIC0tPgo8c3ZnIHZlcnNpb249IjEuMSIgaWQ9IkxheWVyXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4IgoJIHZpZXdCb3g9IjAgMCA1Ni42OSA1Ni42OSIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgNTYuNjkgNTYuNjk7IiB4bWw6c3BhY2U9InByZXNlcnZlIj4KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4KCS5zdDB7ZmlsbDojNDU0OTRDO30KPC9zdHlsZT4KPGc+Cgk8cGF0aCBjbGFzcz0ic3QwIiBkPSJNMTkuNjEsOS4wN2g2LjAxbDE0LjI1LDM5LjI3aC01LjgzbC0zLjk4LTExLjc2SDE0LjUzbC00LjI1LDExLjc2SDQuODNMMTkuNjEsOS4wN3ogTTI4LjM1LDMyLjI1TDIyLjM5LDE0LjkKCQlsLTYuMzMsMTcuMzVIMjguMzV6Ii8+CjwvZz4KPGc+Cgk8cGF0aCBjbGFzcz0ic3QwIiBkPSJNNDkuODYsNDAuMTZjLTAuMzYtMC40My0wLjg4LTAuNjUtMS41NS0wLjY1Yy0wLjkyLDAtMS41NSwwLjM0LTEuODgsMS4wM2MtMC4xOSwwLjQtMC4zMSwxLjAzLTAuMzQsMS45aC0yLjk1CgkJYzAuMDUtMS4zMSwwLjI5LTIuMzcsMC43MS0zLjE4YzAuODEtMS41NCwyLjI1LTIuMzEsNC4zMS0yLjMxYzEuNjMsMCwyLjkzLDAuNDUsMy45LDEuMzZjMC45NywwLjkxLDEuNDUsMi4xLDEuNDUsMy41OQoJCWMwLDEuMTQtMC4zNCwyLjE2LTEuMDIsMy4wNWMtMC40NSwwLjU5LTEuMTgsMS4yNS0yLjIsMS45N2wtMS4yMSwwLjg2Yy0wLjc2LDAuNTQtMS4yOCwwLjkzLTEuNTYsMS4xN3MtMC41MiwwLjUyLTAuNzEsMC44NGg2Ljc0CgkJdjIuNjdINDIuOTZjMC4wMy0xLjExLDAuMjctMi4xMiwwLjcxLTMuMDNjMC40My0xLjAzLDEuNDYtMi4xMiwzLjA3LTMuMjdjMS40LTEsMi4zLTEuNzIsMi43Mi0yLjE1YzAuNjMtMC42NywwLjk1LTEuNDEsMC45NS0yLjIxCgkJQzUwLjQxLDQxLjEzLDUwLjIzLDQwLjU5LDQ5Ljg2LDQwLjE2eiIvPgo8L2c+Cjwvc3ZnPgo=',
			tooltip: 'Subscript',
			text: '',
			onclick: function () {
				editor.execCommand('mceToggleFormat', false, 'font_subscript');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('font_subscript', function (state) {
						btn.active(state);
					});
				});
			}
		});

		editor.addButton('font_color_1', {
			icon: false,
			image: 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMCAyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8cmVjdCB3aWR0aD0iMTAiIGhlaWdodD0iMTAiIGZpbGw9IiNGRjZGNjEiIC8+CiAgPHJlY3QgeD0iMTAiIHdpZHRoPSIxMCIgaGVpZ2h0PSIxMCIgZmlsbD0iI0UwRTBFMCIgLz4KICA8cmVjdCB5PSIxMCIgd2lkdGg9IjEwIiBoZWlnaHQ9IjEwIiBmaWxsPSIjMkM1QkVBIiAvPgogIDxyZWN0IHg9IjEwIiB5PSIxMCIgd2lkdGg9IjEwIiBoZWlnaHQ9IjEwIiBmaWxsPSIjRkZCODRDIiAvPgo8L3N2Zz4=',
			tooltip: 'Color text – Changes font color based on the module’s palette.',
			text: '',
			onclick: function () {
				editor.execCommand('mceToggleFormat', false, 'font_color_1');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('font_color_1', function (state) {
						btn.active(state);
					});
				});
			}
		});

		editor.addButton('font_color_2', {
			icon: false,
			image: 'data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4IiB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHZpZXdCb3g9IjAgMCAyMCAyMCIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgMjAgMjA7IiB4bWw6c3BhY2U9InByZXNlcnZlIj4KCTxyZWN0IHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCIgZmlsbD0iIzgwMUIxNCIvPgo8L3N2Zz4K',
			tooltip: 'Text Color',
			text: '',
			onclick: function () {
				editor.execCommand('mceToggleFormat', false, 'font_color_2');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('font_color_2', function (state) {
						btn.active(state);
					});
				});
			}
		});


		editor.addButton('font_large', {
			icon: false,
			image: 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4KPCEtLSBHZW5lcmF0b3I6IEFkb2JlIElsbHVzdHJhdG9yIDI2LjMuMSwgU1ZHIEV4cG9ydCBQbHVnLUluIC4gU1ZHIFZlcnNpb246IDYuMDAgQnVpbGQgMCkgIC0tPgo8c3ZnIHZlcnNpb249IjEuMSIgaWQ9IkxheWVyXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4IgoJIHZpZXdCb3g9IjAgMCA1Ni42OSA1Ni42OSIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgNTYuNjkgNTYuNjk7IiB4bWw6c3BhY2U9InByZXNlcnZlIj4KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4KCS5zdDB7ZmlsbDojNDU0OTRDO30KPC9zdHlsZT4KPGc+Cgk8cGF0aCBjbGFzcz0ic3QwIiBkPSJNMTguMzYsMTAuMjFoNi4wMWwxNC4yNSwzOC4yN2gtNS44M2wtMy45OC0xMS40NkgxMy4yOEw5LjAzLDQ4LjQ4SDMuNTdMMTguMzYsMTAuMjF6IE0yNy4xLDMyLjhMMjEuMTQsMTUuOQoJCUwxNC44LDMyLjhIMjcuMXoiLz4KPC9nPgo8cmVjdCB4PSI0Mi41NSIgeT0iMTguMSIgY2xhc3M9InN0MCIgd2lkdGg9IjQuNDciIGhlaWdodD0iMTcuNDYiLz4KPHJlY3QgeD0iMzYuMDYiIHk9IjI0LjYiIGNsYXNzPSJzdDAiIHdpZHRoPSIxNy40NiIgaGVpZ2h0PSI0LjQ3Ii8+Cjwvc3ZnPgo=',
			tooltip: 'Large Text',
			text: '',
			onclick: function () {
				editor.execCommand('mceToggleFormat', false, 'font_large');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('font_large', function (state) {
						btn.active(state);
					});
				});
			}
		});

		editor.addButton('font_medium', {
			icon: false,
			image: 'data:image/svg+xml;base64,PHN2ZyB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4IiB2aWV3Qm94PSIwIDAgNTYuNyA1Ni43IiBzdHlsZT0iZW5hYmxlLWJhY2tncm91bmQ6bmV3IDAgMCA1Ni43IDU2Ljc7IiB4bWw6c3BhY2U9InByZXNlcnZlIj48cGF0aCBmaWxsPSIjNDU0OTRDIiBkPSJNMTYuNCwxMC4yaDZsMTQuMywzOC4zaC01LjhsLTQtMTEuNUgxMS4zTDcsNDguNUgxLjZMMTYuNCwxMC4yeiBNMjUuMSwzMi44bC02LTE2LjlsLTYuMywxNi45SDI1LjF6Ii8+PHBvbHlnb24gZmlsbD0iIzQ1NDk0QyIgcG9pbnRzPSI1My41LDE5LjYgNDcsMTkuNiA0NywxMy4xIDQyLjUsMTMuMSA0Mi41LDE5LjYgMzYuMSwxOS42IDM2LjEsMjQuMSA0Mi41LDI0LjEgNDIuNSwzMC42IDQ3LDMwLjYgNDcsMjQuMSA1My41LDI0LjEgIi8+PHJlY3QgZmlsbD0iIzQ1NDk0QyIgeD0iMzYuNSIgeT0iMzQuNyIgY2xhc3M9InN0MCIgd2lkdGg9IjE3LjUiIGhlaWdodD0iNC41Ii8+PC9zdmc+',
			tooltip: 'Medium Text',
			text: '',
			onclick: function () {
				editor.execCommand('mceToggleFormat', false, 'font_medium');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('font_medium', function (state) {
						btn.active(state);
					});
				});
			}
		});

		editor.addButton('font_small', {
			icon: false,
			image: 'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0idXRmLTgiPz4KPCEtLSBHZW5lcmF0b3I6IEFkb2JlIElsbHVzdHJhdG9yIDI2LjMuMSwgU1ZHIEV4cG9ydCBQbHVnLUluIC4gU1ZHIFZlcnNpb246IDYuMDAgQnVpbGQgMCkgIC0tPgo8c3ZnIHZlcnNpb249IjEuMSIgaWQ9IkxheWVyXzEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiIHg9IjBweCIgeT0iMHB4IgoJIHZpZXdCb3g9IjAgMCA1Ni42OSA1Ni42OSIgc3R5bGU9ImVuYWJsZS1iYWNrZ3JvdW5kOm5ldyAwIDAgNTYuNjkgNTYuNjk7IiB4bWw6c3BhY2U9InByZXNlcnZlIj4KPHN0eWxlIHR5cGU9InRleHQvY3NzIj4KCS5zdDB7ZmlsbDojNDU0OTRDO30KPC9zdHlsZT4KPGc+Cgk8cGF0aCBjbGFzcz0ic3QwIiBkPSJNMTguMzYsMTAuMjJoNi4wMWwxNC4yNSwzOC4yN2gtNS44M2wtMy45OC0xMS40NkgxMy4yOEw5LjAzLDQ4LjQ4SDMuNTdMMTguMzYsMTAuMjJ6IE0yNy4xLDMyLjhMMjEuMTQsMTUuOQoJCUwxNC44LDMyLjhIMjcuMXoiLz4KPC9nPgo8cmVjdCB4PSIzNi4wNiIgeT0iMjQuNiIgY2xhc3M9InN0MCIgd2lkdGg9IjE3LjQ2IiBoZWlnaHQ9IjQuNDciLz4KPC9zdmc+Cg==',
			tooltip: 'Small Text',
			text: '',
			onclick: function () {
				editor.execCommand('mceToggleFormat', false, 'font_small');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('font_small', function (state) {
						btn.active(state);
					});
				});
			}
		});

		editor.addButton('h_line', {
			icon: 'hr',
			tooltip: 'Horizontal Line',
			text: '',
			onclick: function () {
				editor.execCommand('mceToggleFormat', false, 'h_line');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('h_line', function (state) {
						btn.active(state);
					});
				});
			}
		});

		editor.addButton('font_underline', {
			icon: 'underline',
			tooltip: 'Underline',
			text: '',
			onclick: function () {
				editor.execCommand('mceToggleFormat', false, 'font_underline');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('font_underline', function (state) {
						btn.active(state);
					});
				});
			}
		});

		editor.addCommand('customCleanText', function (ui, v) {
			let message = 'Clearing the text will remove all previously applied styles and unnecessary tags.';
			editor.windowManager.confirm(message, function (ok) {
				if (ok) {
					editor.selection.collapse();//remove prevoius selection
					editor.execCommand('RemoveFormat', false, 'clean_text');//use empty selection RemoveFormat to generate 'undo'
					editor.execCommand('SelectAll', false, 'clean_text');//select al content
					let html = editor.selection.getContent({ format: 'html' });//get selection as html
					document.body.insertAdjacentHTML('beforeend', '<div id="tmp-735201-2034">' + html + '</div>');//create temp div element
					let tmp = document.getElementById('tmp-735201-2034');
					tmp.querySelectorAll('a').forEach((el) => {//replace tags <a> with pseudo tags [a]
						let href = el.getAttribute('href');
						let target = el.getAttribute('target');
						if (!target) {
							target = '';
						}
						el.insertAdjacentHTML('afterend', '[a href="' + href + '" target="' + target + '"]' + el.innerHTML + '[/a]');
						el.remove();
					});
					html = String(tmp.innerHTML)//replace another tags with pseudo tags
						.split('<hr />').join('[hr]').split('<ul').join('[ul]<ul')
						.split('</ul>').join('</ul>[/ul]')
						.split('<ol').join('[ol]<ol')
						.split('</ol>').join('</ol>[/ol]')
						.split('<li').join('[li]<li')
						.split('</li>').join('</li>[/li]')
						.split('<p').join('[p]<p')
						.split('</p>').join('</p>[/p]')
						.split('<table').join('[table]<table')
						.split('</table>').join('</table>[/table]')
						.split('<thead').join('[thead]<thead')
						.split('</thead>').join('</thead>[/thead]')
						.split('<tr').join('[tr]<tr')
						.split('</tr>').join('</tr>[/tr]')
						.split('<th').join('[th]<th')
						.split('</th>').join('</th>[/th]')
						.split('<td').join('[td]<td')
						.split('</td>').join('</td>[/td]')
						.split('<tbody').join('[tbody]<tbody')
						.split('</tbody>').join('</tbody>[/tbody]')
						.split('<tfooter').join('[tfooter]<tfooter')
						.split('</tfooter>').join('</tfooter>[/tfooter]')
						.split('<iframe').join('[iframe')
						.split('></iframe>').join('][/iframe]')
						.split('<br>').join('[br]')
						.split('<img ').join('[img ')
						.split(' />').join(' /]')
						.split('"/>').join('"/]')
						.split('&nbsp;').join(' ')
						.replace(/(<([^>]+)>)/ig, '')//remove unnecessary tags
						.split('[p]').join('<p>')//restore tags from pseudo tags
						.split('[/p]').join('</p>')
						.split('[table]').join('<table>')
						.split('[/table]').join('</table>')
						.split('[thead]').join('<thead>')
						.split('[/thead]').join('</thead>')
						.split('[tr]').join('<tr>')
						.split('[/tr]').join('</tr>')
						.split('[th]').join('<th>')
						.split('[/th]').join('</th>')
						.split('[td]').join('<td>')
						.split('[/td]').join('</td>')
						.split('[tbody]').join('<tbody>')
						.split('[/tbody]').join('</tbody>')
						.split('[tfooter]').join('<tfooter>')
						.split('[/tfooter]').join('</tfooter>')
						.split('[br]').join('<br>')
						.split('[ul]').join('<ul>')
						.split('[/ul]').join('</ul>')
						.split('[ol]').join('<ol>')
						.split('[/ol]').join('</ol>')
						.split('[li]').join('<li>')
						.split('[/li]').join('</li>')
						.split('[hr]').join('<hr />')
						.split('[iframe').join('<iframe')
						.split('][/iframe]').join('></iframe>')
						.split('"]').join('">')
						.split('[img ').join('<img ')
						.split(' /]').join(' />')
						.split('"/]').join('"/>')
						.split('[a').join('<a')
						.split('[/a]').join('</a>')
						;
					editor.setContent(html);//apply cleaned content
					tmp.remove();//remove temp div element
				}
			});
		});

		editor.addButton('clean_text', {
			icon: false,
			tooltip: 'Clean Text',
			image: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNHB4IiBoZWlnaHQ9IjI0cHgiIHByZXNlcnZlQXNwZWN0UmF0aW89InhNaWRZTWlkIG1lZXQiIHZpZXdCb3g9IjAgMCAyNCAyNCI+PHBhdGggZmlsbD0iIzRBNTA1NSIgZD0iTTE2IDExaC0xVjNjMC0xLjEtLjktMi0yLTJoLTJjLTEuMSAwLTIgLjktMiAydjhIOGMtMi43NiAwLTUgMi4yNC01IDV2N2gxOHYtN2MwLTIuNzYtMi4yNC01LTUtNXptLTUtOGgydjhoLTJWM3ptOCAxOGgtMnYtM2MwLS41NS0uNDUtMS0xLTFzLTEgLjQ1LTEgMXYzaC0ydi0zYzAtLjU1LS40NS0xLTEtMXMtMSAuNDUtMSAxdjNIOXYtM2MwLS41NS0uNDUtMS0xLTFzLTEgLjQ1LTEgMXYzSDV2LTVjMC0xLjY1IDEuMzUtMyAzLTNoOGMxLjY1IDAgMyAxLjM1IDMgM3Y1eiIvPjwvc3ZnPg==',
			text: '',
			onclick: function (e) {
				//editor.execCommand('mceToggleFormat', false, 'clean_text');
				editor.execCommand('customCleanText', false, 'clean_text');
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('clean_text', function (state) {
						//btn.active(state);
					});
				});
			}
		});

		editor.addButton('list_no_bullets', {
			icon: '',
			tooltip: 'Add/remove bulletpoints from list',
			image: 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACgAAAAoCAYAAACM/rhtAAAACXBIWXMAABYlAAAWJQFJUiTwAAACnklEQVRYhe2Y32tSYRjHv2fr3IUplGR/yDAmMhAvvMg2nc4UlU4XdiIIuupmXbT/weGNMWO2TtOom8Qx+7FE8CKiIqKuc8SCLHa31tNFunU8r+5154fB9oUX9PVVP359nx88AhHhf9bYqAEO0jGgXh0JwCwA6qysAZ+nkqAzil0AWjOxNADg0coSAAj6sfZ1gvdgLl+gjXoDRIDX40ZGSgsA5otKyUgejbgAc/kCVarre88r1RpO2WwUm53Bw/ITAEAkFASAxZEAbtQbmr2zzjPodU8pP5bvK2X5MCDj42NYXb6ruR5cQdJ7TR12O6a8HpV7DocdlWrtMGwDxeWg1+NWfXkkHNS4F/D7FgJ+321j8TgBM1JaEEWR6o0mbLaTCPh96EZuJBREPBpehAn3jxsQAKRkXJCScQC4U1RK8z0vfwOwaSRYV8MmaheA0/9uxKNhwCT3gOEB5aJSkhmpxRT3gOEA+7m3YCRQr7jv4Os3b1sfP31mJWbT3AM4HczlC/R1a0u1Z4V7AKeD795/QEZKqVLL85evMOX1bALAbOIy7e7+1gWiq5JcvBDQJOaf29u6gHjF026pWqpuWWu3f+BSJGRoa8USz1+saalcTicCfp/pcAAAIhq0XERE03Mpmp5L0fKDVSKibGf/oPcasg66gzKjITWtrLE0CNDyssbSIEDLyxpL/QCZ7l2/eUtOSDLl8kuWzUv6RbHGvadr6/jS+mtepVqDKIokJeMjSTNM96SrN1SH6o0mOv2h5ZVE497asxf43m6rDlk1FWM5qHHv3oqiOTR5fmLvMeuXGyUWoCZyk7HotZ2dX1RvNEFEmHRP4EoqYUklYdVi6hllnIPFqUVNoy0vWdpX1qqS1m/pHR6ZriMxHzRVx4B69QfBcOUPKHLx5AAAAABJRU5ErkJggg==',
			text: '',
			onclick: function (evt) {
				const node = tinyMCE.activeEditor.selection.getNode();
				if (node.nodeName == 'UL') {
					node.classList.toggle('no-bullet-points');
				}
				if (node.nodeName == 'LI') {
					node.parentNode.classList.toggle('no-bullet-points');
				}
				tinymce.activeEditor.undoManager.add();
			},
			onpostrender: function () {
				var btn = this;
				editor.on('init', function () {
					editor.formatter.formatChanged('list_no_bullets', function (state) {
						btn.active(state);
					});
				});
			}
		});

		let $mediaButton = document.querySelector('#wp-' + editor.id + '-media-buttons button.insert-media');
		if (!!$mediaButton) {
			editor.addButton('add_media_custom', {
				icon: 'image',
				tooltip: 'Add Media',
				text: 'Add Media',
				classes: 'custom-media-button',
				onclick: function () {
					let $mediaButton = document.querySelector('#wp-' + editor.id + '-media-buttons button.insert-media');
					$mediaButton.click();
				},
				onpostrender: function () {
					var btn = this;
					editor.on('init', function () {
						editor.formatter.formatChanged('add_media_custom', function (state) {
							btn.active(state);
						});
					});
				}
			});
		}

		editor.addButton('learn_more_separator', {
			icon: false,
			tooltip: 'Insert Read More separator',
			image: 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIiBzdHJva2U9IiM0NTQ5NEMiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIj48cGF0aCBkPSJNOCAxOGwtNi02IDYtNiIvPjxwYXRoIGQ9Ik0yIDEyaDEyIi8+PHBhdGggZD0iTTE2IDE4bDYtNi02LTYiLz48cGF0aCBkPSJNMjIgMTJIMTAiLz48L3N2Zz4=',
			text: '',
			onclick: function () {
				editor.insertContent('<!--more-->');
			}
		});

	});
})();