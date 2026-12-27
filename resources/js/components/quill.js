import Quill from 'quill';
import 'quill/dist/quill.snow.css';
import '../../css/components/quill.css';
const DEFAULT_TOOLBAR = [
    [{ header: [1, 2, 3, false] }],
    ['bold', 'italic', 'underline', 'strike'],
    [{ color: [] }, { background: [] }],
    [{ list: 'ordered' }, { list: 'bullet' }],
    ['blockquote', 'link', 'image'],
    ['clean'],
];

const ALLOWED_FORMATS = [
    'header', 'bold', 'italic', 'underline', 'strike',
    'color', 'background', 'list', 'blockquote',
    'link', 'image', 'align', 'direction', 'indent',
];

function pasteMatcher(node, delta) {
    delta.ops = delta.ops.map((op) => {
        if (op.attributes) {
            delete op.attributes.color;
            delete op.attributes.background;
            delete op.attributes.font;
            delete op.attributes.size;
        }
        return op;
    });
    return delta;
}

// Semantic HTML: real <ul>/<ol>/<li>, no Quill-internal markup (ql-ui, data-list)
function getHtml(quill) {
    const html = quill.getSemanticHTML().replace(/&nbsp;/g, ' ');
    return quill.getText().trim() === '' && !html.includes('<img') ? '' : html;
}

function prettyHtml(html) {
    return html
        .replace(/<\/(p|h[1-3]|li|ul|ol|blockquote)>/g, '</$1>\n')
        .replace(/<(ul|ol)>/g, '<$1>\n')
        .trim();
}

function registerQuillField() {
    Alpine.data('quillField', (config) => {
        // Kept in a closure, NOT in Alpine's reactive state: Alpine wraps data
        // in a Proxy, which breaks Quill's internals ("reading 'offset'").
        let quill = null;
        let lastValue = null;
        let codeMode = false;
        let codeArea = null;
        let codeButton = null;

        return {
            init() {
                this.$nextTick(() => {
                    const editor = document.getElementById(config.editorId);
                    if (!editor || quill) return;

                    editor.setAttribute('dir', config.dir ?? 'ltr');

                    quill = new Quill(editor, {
                        theme: 'snow',
                        formats: ALLOWED_FORMATS,
                        modules: {
                            toolbar: config.toolbar ?? DEFAULT_TOOLBAR,
                            clipboard: {
                                matchers: [[Node.ELEMENT_NODE, pasteMatcher]],
                            },
                        },
                    });

                    const wire = this.$wire;
                    const setWire = (key, value) => wire.$set(key, value, false);

                    const initial = wire.$get(config.wireModel) ?? '';
                    lastValue = initial;
                    if (initial) {
                        quill.clipboard.dangerouslyPasteHTML(initial, 'silent');
                    }

                    // ---- Code view ----
                    const toolbar = quill.getModule('toolbar').container;
                    toolbar.classList.add('max-w-full');
                    quill.root.classList.add('min-w-0', 'max-w-full');

                    const group = document.createElement('span');
                    group.className = 'ql-formats';
                    codeButton = document.createElement('button');
                    codeButton.type = 'button';
                    codeButton.title = 'HTML';
                    codeButton.textContent = '</>';
                    codeButton.style.cssText =
                        'width:auto;padding:0 6px;font:bold 12px monospace;';
                    group.appendChild(codeButton);
                    toolbar.appendChild(group);

                    codeArea = document.createElement('textarea');
                    codeArea.setAttribute('dir', 'ltr');
                    codeArea.spellcheck = false;
                    codeArea.style.cssText =
                        'display:none;width:100%;box-sizing:border-box;min-height:200px;' +
                        'padding:12px 15px;border:1px solid #ccc;border-top:0;resize:vertical;' +
                        'font:13px/1.5 ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;' +
                        'background:#1e1e1e;color:#d4d4d4;outline:none;';
                    quill.container.insertAdjacentElement('afterend', codeArea);

                    codeArea.addEventListener('input', () => {
                        lastValue = codeArea.value;
                        setWire(config.wireModel, codeArea.value);
                    });

                    codeButton.addEventListener('click', () => {
                        codeMode = !codeMode;

                        if (codeMode) {
                            // Design -> Code
                            const html = getHtml(quill);
                            codeArea.value = prettyHtml(html);
                            codeArea.style.minHeight = quill.container.offsetHeight + 'px';
                            quill.container.style.display = 'none';
                            codeArea.style.display = 'block';
                            codeArea.focus();
                        } else {
                            // Code -> Design
                            quill.clipboard.dangerouslyPasteHTML(codeArea.value, 'silent');
                            codeArea.style.display = 'none';
                            quill.container.style.display = '';
                            const html = getHtml(quill);
                            lastValue = html;
                            setWire(config.wireModel, html);
                        }

                        toolbar.querySelectorAll('button, .ql-picker').forEach((el) => {
                            if (el === codeButton) return;
                            el.style.pointerEvents = codeMode ? 'none' : '';
                            el.style.opacity = codeMode ? '0.4' : '';
                        });
                        codeButton.classList.toggle('ql-active', codeMode);
                    });

                    // ---- Editor -> Livewire (deferred: no request per keystroke) ----
                    quill.on('text-change', (delta, oldDelta, source) => {
                        if (source === 'silent') return;
                        const html = getHtml(quill);
                        lastValue = html;
                        setWire(config.wireModel, html);
                    });

                    // ---- Livewire -> Editor (form reset, locale switch, loaded record) ----
                    wire.$watch(config.wireModel, (value) => {
                        value = value ?? '';
                        if (value === lastValue) return;
                        lastValue = value;
                        quill.clipboard.dangerouslyPasteHTML(value, 'silent');
                        if (codeMode) codeArea.value = prettyHtml(value);
                    });
                });
            },

            destroy() {
                codeArea?.remove();
                quill = null;
            },
        };
    });
}

if (window.Alpine) {
    registerQuillField();
} else {
    document.addEventListener('alpine:init', registerQuillField);
}
