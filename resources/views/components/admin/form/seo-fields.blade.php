@props(['localeCode'])

@php
    $titleModel = "translations.{$localeCode}.title";
    $descriptionModel = "translations.{$localeCode}.description";
    $descriptionEditorId = 'quill-' . str($descriptionModel)->slug();

    $seoModels = [
        'meta_title' => "seoTranslations.{$localeCode}.meta_title",
        'meta_description' => "seoTranslations.{$localeCode}.meta_description",
        'og_title' => "seoTranslations.{$localeCode}.og_title",
        'og_description' => "seoTranslations.{$localeCode}.og_description",
        'twitter_title' => "seoTranslations.{$localeCode}.twitter_title",
        'twitter_description' => "seoTranslations.{$localeCode}.twitter_description",
    ];
@endphp

<div class="space-y-4" x-data="{
    titlePath: @js($titleModel),
    descriptionPath: @js($descriptionModel),
    editorId: @js($descriptionEditorId),
    targets: @js($seoModels),
    limits: {
        meta_title: 60,
        meta_description: 160,
        og_title: 70,
        og_description: 200,
        twitter_title: 70,
        twitter_description: 200,
    },
    titleText: '',
    descriptionHtml: '',
    auto: {},
    initialized: false,
    timer: null,

    clean(value) {
        const doc = new DOMParser().parseFromString(value ?? '', 'text/html');

        return (doc.body.textContent || '').replace(/\s+/g, ' ').trim();
    },

    limit(text, max) {
        if (text.length <= max) return text;

        const cut = text.slice(0, max - 1);
        const lastSpace = cut.lastIndexOf(' ');

        return (lastSpace > max * 0.6 ? cut.slice(0, lastSpace) : cut).trim() + '…';
    },

    generated() {
        const title = (this.titleText ?? '').trim();
        const description = this.clean(this.descriptionHtml);

        const source = {
            meta_title: title,
            meta_description: description,
            og_title: title,
            og_description: description,
            twitter_title: title,
            twitter_description: description,
        };

        const result = {};
        Object.keys(source).forEach(key => {
            result[key] = this.limit(source[key], this.limits[key]);
        });

        return result;
    },

    schedule() {
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.apply(), 300);
    },

    apply() {
        if (!this.initialized) return;

        const values = this.generated();

        Object.entries(this.targets).forEach(([key, path]) => {
            if (!this.auto[key]) return;

            const next = values[key] ?? '';

            if (($wire.get(path) ?? '') !== next) {
                $wire.$set(path, next, false);
            }
        });
    },

    // Manual typing in an SEO field: stop auto for it, clearing it resumes auto
    fieldKey(el) {
        for (const [key, path] of Object.entries(this.targets)) {
            if ([...el.attributes].some(a => a.name.startsWith('wire:model') && a.value === path)) {
                return key;
            }
        }

        return null;
    },

    onFieldInput(e) {
        const el = e.target;
        if (!el || !el.attributes) return;

        const key = this.fieldKey(el);
        if (!key) return;

        this.auto[key] = (el.value ?? '') === '';

        if (this.auto[key]) this.schedule();
    },

    watchTitle() {
        const input = document.querySelector(`[wire\\:model='${this.titlePath}']`);
        if (!input) return;

        input.addEventListener('input', () => {
            this.titleText = input.value;
            this.schedule();
        });
    },

    watchEditor() {
        const container = document.getElementById(this.editorId);
        if (!container) return;

        container.addEventListener('input', () => {
            const editor = container.querySelector('.ql-editor');
            if (!editor) return;

            this.descriptionHtml = editor.innerHTML;
            this.schedule();
        });

        container.addEventListener('keyup', () => {
            const editor = container.querySelector('.ql-editor');
            if (!editor) return;

            this.descriptionHtml = editor.innerHTML;
            this.schedule();
        });





    },

    init() {
        this.titleText = $wire.get(this.titlePath) ?? '';
        this.descriptionHtml = $wire.get(this.descriptionPath) ?? '';

        const defaults = this.generated();

        Object.entries(this.targets).forEach(([key, path]) => {
            const current = $wire.get(path) ?? '';

            this.auto[key] = current === '' || current === defaults[key];

            if (current === '' && defaults[key] !== '') {
                $wire.$set(path, defaults[key], false);
            }
        });

        this.initialized = true;

        this.$nextTick(() => {
            this.watchTitle();
            this.watchEditor();
        });
    },
}" x-on:input="onFieldInput($event)">
    <x-admin.form.text-input :label="__('Meta Title')" :model="$seoModels['meta_title']" />

    <x-admin.form.textarea-input :label="__('Meta Description')" :model="$seoModels['meta_description']" :rows="3" />

    <x-admin.form.text-input :label="__('Meta Keywords')" :model="'seoTranslations.' . $localeCode . '.meta_keywords'" />
    <p class="text-xs text-zinc-500 dark:text-zinc-400">
        {{ __('Optional. Enter relevant keywords separated by commas. Google does not use meta keywords for search rankings.') }}
    </p>






    <flux:separator text="{{ __('Open Graph') }}" />

    <x-admin.form.text-input :label="__('OG Title')" :model="$seoModels['og_title']" />

    <x-admin.form.textarea-input :label="__('OG Description')" :model="$seoModels['og_description']" :rows="2" />

    <flux:separator text="{{ __('Twitter Card') }}" />

    <x-admin.form.text-input :label="__('Twitter Title')" :model="$seoModels['twitter_title']" />

    <x-admin.form.textarea-input :label="__('Twitter Description')" :model="$seoModels['twitter_description']" :rows="2" />
</div>
