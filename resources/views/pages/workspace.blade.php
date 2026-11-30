@extends('layouts.app')

@section('title', 'PDF Splitter Workspace')
@section('meta_description', 'PDF Splitter with a clearer visual workflow — from first input to export — plus a premium admin overview.')

@section('content')
<section class="section">
    <div class="wrap">
        <h2>PDF Splitter — visual workspace</h2>
        <p class="lede">Run PDF Splitter on a calm visual stage — upload or enter inputs, preview results, export cleanly — while ops track usage in Filament.</p>
        
<div class="tool-shell" x-data="toolWorkspace()" x-init="boot()">
    <div class="tool-rail">
        <ol><li class="tool-step" data-step="1"><span>1</span>Add your PDF Splitter inputs</li><li class="tool-step" data-step="2"><span>2</span>Preview on the visual stage</li><li class="tool-step" data-step="3"><span>3</span>Tune presets</li><li class="tool-step" data-step="4"><span>4</span>Export or share</li></ol>
        <div class="tool-meta">
            <div><span>Status</span><strong x-text="status">Idle</strong></div>
            <div><span>Preset</span><strong x-text="preset">Balanced</strong></div>
        </div>
    </div>
    <div class="tool-stage">
        <header class="tool-stage-head">
            <h3>PDF Splitter</h3>
            <p>Visual workspace — preview state before you export.</p>
        </header>
        
        <div class="dropzone" x-on:click="$refs.file.click()" x-on:dragover.prevent x-on:drop.prevent="files = [...($event.dataTransfer.files||[])]; status='Ready to process'">
            <strong>Drop files for PDF Splitter</strong>
            <p>or click to browse — demo mode stays on-device</p>
            <input type="file" x-ref="file" multiple class="sr-only" x-on:change="files = [...$event.target.files]; status='Ready to process'">
        </div>
        <ul class="file-list" x-show="files.length"><template x-for="f in files" :key="f.name"><li x-text="f.name + ' · ' + Math.round(f.size/1024) + ' KB'"></li></template></ul>
        
        <div class="tool-actions">
            <button type="button" class="btn btn-ghost" x-on:click="preset = ['Balanced','Fast','Quality'][Math.floor(Math.random()*3)]">Cycle preset</button>
            <button type="button" class="btn btn-primary" x-on:click="runTool()">Run PDF Splitter</button>
        </div>
        <p class="tool-note">Demo UI for portfolio & local install. Wire queue workers / APIs for production processing.</p>
    </div>
</div>

    </div>
</section>
@endsection
