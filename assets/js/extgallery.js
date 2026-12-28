/* extGallery: viewer with slideshow, upload of many photos, sorting. No library needed. */
(() => {
    'use strict';
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
    const make = (tag, attributes = {}, ...children) => {
        const node = document.createElement(tag);
        for (const [name, value] of Object.entries(attributes)) {
            node.setAttribute(name, value);
        }
        node.append(...children);
        return node;
    };

    /* ---- viewer ---- */
    const viewer = (grid) => {
        const links = $$('a[data-large]', grid);
        if (!links.length || !window.HTMLDialogElement) {
            return null;
        }
        const words = grid.dataset;
        const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
        let dialog, image, title, text, count, details, playButton, index = 0, timer = 0, startX = null;

        const show = (next) => {
            index = (next + links.length) % links.length;
            const link = links[index];
            image.src = link.dataset.large;
            image.alt = link.dataset.title;
            title.textContent = link.dataset.title;
            text.textContent = link.dataset.text;
            details.href = link.href;
            count.textContent = `${index + 1} / ${links.length}`;
            if (links.length > 1) {
                new Image().src = links[(index + 1) % links.length].dataset.large;
            }
        };
        const play = (on) => {
            clearInterval(timer);
            timer = on ? setInterval(() => show(index + 1), 5000) : 0;
            playButton.textContent = on ? words.pause : words.play;
        };
        const build = () => {
            image = make('img', {alt: ''});
            title = make('strong');
            text = make('p');
            count = make('span');
            details = make('a', {href: '#'}, words.details);
            playButton = make('button', {type: 'button'}, words.play);
            const close = make('button', {type: 'button'}, words.close);
            const back = make('button', {type: 'button', class: 'eg-go', 'data-step': '-1', 'aria-label': words.previous}, '‹');
            const on = make('button', {type: 'button', class: 'eg-go', 'data-step': '1', 'aria-label': words.next}, '›');
            const stage = make('div', {class: 'eg-light-stage'}, image, back, on);
            dialog = make('dialog', {class: 'eg-light'}, stage, make('footer', {}, make('div', {}, title, text), count, details, playButton, close));
            back.hidden = on.hidden = playButton.hidden = links.length < 2;
            for (const button of [back, on]) {
                button.addEventListener('click', () => { play(false); show(index + Number(button.dataset.step)); });
            }
            playButton.addEventListener('click', () => play(!timer));
            close.addEventListener('click', () => dialog.close());
            dialog.addEventListener('close', () => { play(false); links[index].focus(); });
            dialog.addEventListener('keydown', (event) => {
                const step = {ArrowLeft: -1, ArrowRight: 1}[event.key];
                if (step && links.length > 1) {
                    event.preventDefault();
                    play(false);
                    show(index + step * (document.dir === 'rtl' ? -1 : 1));
                }
            });
            stage.addEventListener('pointerdown', (event) => { startX = event.clientX; });
            stage.addEventListener('pointerup', (event) => {
                const moved = event.clientX - (startX ?? event.clientX);
                startX = null;
                if (Math.abs(moved) > 50 && links.length > 1) {
                    play(false);
                    show(index + (moved < 0 ? 1 : -1));
                }
            });
            image.draggable = false;
            document.body.append(dialog);
        };
        const open = (at, playing = false) => {
            if (!dialog) {
                build();
            }
            show(at);
            dialog.showModal();
            play(playing && links.length > 1 && !still);
        };
        links.forEach((link, at) => link.addEventListener('click', (event) => {
            if (!event.ctrlKey && !event.metaKey && !event.shiftKey) {
                event.preventDefault();
                open(at);
            }
        }));
        return open;
    };

    /* ---- upload ---- */
    const upload = (form) => {
        const words = form.dataset;
        const input = form.querySelector('input[type=file]');
        const drop = form.querySelector('.eg-drop');
        const list = form.querySelector('.eg-queue');
        const button = form.querySelector('button[type=submit]');
        const finish = form.querySelector('.eg-finish');
        const queue = new Map();
        const label = button.textContent;
        let busy = false;

        const refresh = () => {
            const waiting = [...queue.values()].filter((entry) => !entry.done).length;
            button.disabled = busy || !waiting;
            button.textContent = waiting ? words.send.replace('%s', waiting) : label;
        };
        const add = (files) => {
            for (const file of files) {
                const url = URL.createObjectURL(file);
                const name = make('input', {type: 'text', class: 'form-control', maxlength: '150', 'aria-label': words.title});
                name.value = file.name.replace(/\.[^.]+$/, '').replace(/[_\-\s]+/g, ' ').trim();
                const state = make('span');
                const bar = make('progress', {max: '1', value: '0'});
                const remove = make('button', {type: 'button', class: 'btn btn-outline-secondary btn-sm'}, words.remove);
                const row = make('li', {}, make('img', {src: url, alt: ''}), make('div', {}, name, bar, state), remove);
                const problem = !/^image\/(jpeg|png|gif|webp)$/.test(file.type) ? words.type : file.size > Number(words.max) ? words.large : '';
                bar.hidden = true;
                if (problem) {
                    state.textContent = `${file.name}: ${problem}`;
                    state.className = 'is-bad';
                    name.hidden = true;
                } else {
                    queue.set(row, {file, name, state, bar, remove, done: false});
                }
                remove.addEventListener('click', () => {
                    queue.delete(row);
                    URL.revokeObjectURL(url);
                    row.remove();
                    refresh();
                });
                list.append(row);
            }
            input.value = '';
            refresh();
        };
        const send = (entry) => new Promise((resolve) => {
            const data = new FormData(form);
            data.delete('photos[]');
            data.append('photos[]', entry.file);
            data.append('photo_title', entry.name.value);
            data.append('script', '1');
            const request = new XMLHttpRequest();
            entry.bar.hidden = false;
            entry.remove.hidden = true;
            request.upload.addEventListener('progress', (event) => { entry.bar.value = event.loaded / event.total; });
            request.addEventListener('loadend', () => {
                let answer;
                try {
                    answer = JSON.parse(request.responseText);
                } catch {
                    answer = {ok: false, text: words.failed};
                }
                entry.done = answer.ok;
                entry.bar.hidden = true;
                entry.name.disabled = answer.ok;
                entry.remove.hidden = answer.ok;
                entry.state.textContent = answer.text;
                entry.state.className = answer.ok ? '' : 'is-bad';
                resolve(answer.ok);
            });
            request.open('POST', form.action);
            request.send(data);
        });

        input.addEventListener('change', () => add([...input.files]));
        for (const type of ['dragenter', 'dragover', 'dragleave', 'drop']) {
            drop.addEventListener(type, (event) => {
                event.preventDefault();
                drop.classList.toggle('is-over', type === 'dragenter' || type === 'dragover');
                if (type === 'drop') {
                    add([...event.dataTransfer.files]);
                }
            });
        }
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const album = form.elements.cat_id.value;
            let added = 0;
            busy = true;
            refresh();
            for (const entry of [...queue.values()].filter((item) => !item.done)) {
                added += await send(entry) ? 1 : 0;
            }
            busy = false;
            refresh();
            if (added) {
                finish.href = `public-album.php?id=${encodeURIComponent(album)}&sort=newest`;
                finish.textContent = words.done;
                finish.hidden = false;
            }
        });
        window.addEventListener('beforeunload', (event) => {
            if (busy) {
                event.preventDefault();
            }
        });
        refresh();
    };

    /* ---- order of the photos in the administration ---- */
    const order = (list) => {
        let moving = null;
        const changed = () => list.closest('form').querySelector('[data-eg-save]')?.removeAttribute('disabled');
        for (const card of $$('.eg-card', list)) {
            card.draggable = true;
            card.addEventListener('dragstart', (event) => {
                moving = card;
                card.classList.add('is-moving');
                event.dataTransfer.effectAllowed = 'move';
            });
            card.addEventListener('dragend', () => { card.classList.remove('is-moving'); moving = null; });
            card.addEventListener('dragover', (event) => {
                if (!moving || moving === card) {
                    return;
                }
                event.preventDefault();
                const box = card.getBoundingClientRect();
                card[event.clientX > box.left + box.width / 2 ? 'after' : 'before'](moving);
                changed();
            });
            for (const button of $$('button[data-step]', card)) {
                button.hidden = false;
                button.addEventListener('click', () => {
                    const other = button.dataset.step === '-1' ? card.previousElementSibling : card.nextElementSibling;
                    if (other) {
                        other[button.dataset.step === '-1' ? 'before' : 'after'](card);
                        button.focus();
                        changed();
                    }
                });
            }
        }
    };

    const start = () => {
        const openers = $$('.eg-grid').map(viewer);
        const first = $$('.eg-grid').findIndex((grid) => !grid.closest('.eg-block'));
        for (const button of $$('[data-eg-play]')) {
            if (openers[first]) {
                button.hidden = false;
                button.addEventListener('click', () => openers[first](0, true));
                if (location.hash === '#play') {
                    openers[first](0, true);
                }
            }
        }
        $$('.eg-sort select').forEach((select) => select.addEventListener('change', () => select.form.submit()));
        $$('form.eg-upload').forEach(upload);
        $$('.eg-order').forEach(order);
        for (const box of $$('[data-eg-all]')) {
            box.addEventListener('change', () => $$('input[name="photo[]"]', box.form).forEach((item) => { item.checked = box.checked; }));
        }
        for (const button of $$('[data-eg-copy]')) {
            if (navigator.clipboard) {
                button.hidden = false;
                button.addEventListener('click', async () => {
                    await navigator.clipboard.writeText(location.href);
                    button.textContent = button.dataset.done;
                });
            }
        }
    };
    document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', start) : start();
})();
