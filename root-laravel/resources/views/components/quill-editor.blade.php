@props(['id' => 'editor', 'name' => 'content', 'value' => '', 'placeholder' => 'Start writing...', 'height' => 400])

<!-- Quill.js CSS -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.0/dist/quill.snow.css" rel="stylesheet">

<style>
    .quill-editor {
        min-height: {{ $height }}px;
        background-color: white;
    }
    
    .dark .quill-editor {
        background-color: #1e293b;
        color: #f1f5f9;
        border-color: #334155;
    }
    
    .dark .ql-toolbar {
        background-color: #0f172a;
        border-color: #334155;
    }
    
    .dark .ql-container {
        border-color: #334155;
    }
    
    .dark .ql-stroke {
        stroke: #cbd5e1;
    }
    
    .dark .ql-fill {
        fill: #cbd5e1;
    }
    
    .dark .ql-picker-label {
        color: #cbd5e1;
    }
    
    .dark .ql-picker-options {
        background-color: #1e293b;
        border-color: #334155;
    }
    
    .dark .ql-active {
        color: #0ea5e9 !important;
    }
    
    .dark .ql-picker.ql-expanded .ql-picker-label {
        color: #0ea5e9;
    }
    
    .dark .ql-editor.ql-blank::before {
        color: #64748b;
    }
    
    .ql-editor {
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 14px;
    }
</style>

<!-- Quill.js Toolbar -->
<div id="{{ $id }}-toolbar" class="ql-toolbar ql-snow">
    <span class="ql-formats">
        <select class="ql-header" title="Heading">
            <option value="1">Heading 1</option>
            <option value="2">Heading 2</option>
            <option value="3">Heading 3</option>
            <option selected>Normal</option>
        </select>
    </span>
    <span class="ql-formats">
        <select class="ql-size" title="Size">
            <option value="small">Small</option>
            <option selected>Normal</option>
            <option value="large">Large</option>
            <option value="huge">Huge</option>
        </select>
    </span>
    <span class="ql-formats">
        <button class="ql-bold" title="Bold"></button>
        <button class="ql-italic" title="Italic"></button>
        <button class="ql-underline" title="Underline"></button>
        <button class="ql-strike" title="Strikethrough"></button>
    </span>
    <span class="ql-formats">
        <select class="ql-color" title="Text Color"></select>
        <select class="ql-background" title="Background Color"></select>
    </span>
    <span class="ql-formats">
        <button class="ql-list" value="ordered" title="Ordered List"></button>
        <button class="ql-list" value="bullet" title="Bullet List"></button>
        <select class="ql-align" title="Alignment"></select>
    </span>
    <span class="ql-formats">
        <button class="ql-blockquote" title="Block Quote"></button>
        <button class="ql-code-block" title="Code Block"></button>
    </span>
    <span class="ql-formats">
        <button class="ql-link" title="Link"></button>
        <button class="ql-image" title="Image"></button>
        <button class="ql-video" title="Video"></button>
    </span>
    <span class="ql-formats">
        <button class="ql-clean" title="Remove Formatting"></button>
    </span>
</div>

<!-- Quill.js Editor -->
<div id="{{ $id }}" class="quill-editor ql-snow"></div>

<!-- Hidden textarea to store the content -->
<textarea name="{{ $name }}" id="{{ $id }}-hidden" class="hidden">{{ old($name, $value) }}</textarea>

<!-- Quill.js JS -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.0/dist/quill.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quill = new Quill('#{{ $id }}', {
            theme: 'snow',
            placeholder: '{{ $placeholder }}',
            modules: {
                toolbar: {
                    container: '#{{ $id }}-toolbar',
                    handlers: {
                        image: imageHandler
                    }
                }
            }
        });
        
        // Set initial content
        const initialValue = `{!! old($name, $value) !!}`;
        if (initialValue) {
            quill.root.innerHTML = initialValue;
        }
        
        // Sync content to hidden textarea on change
        const hiddenInput = document.getElementById('{{ $id }}-hidden');
        quill.on('text-change', function() {
            hiddenInput.value = quill.root.innerHTML;
        });
        
        // Image handler - simple upload
        function imageHandler() {
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
            input.click();
            
            input.onchange = () => {
                const file = input.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const range = quill.getSelection(true);
                        quill.insertEmbed(range.index, 'image', e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            };
        }
        
        // Store quill instance globally for form submission
        window['{{ $id }}'] = quill;
    });
</script>
