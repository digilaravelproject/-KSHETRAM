@extends('admin.layouts.app')
@section('title', 'Edit '.$page->title)

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
<style>
    .editor-head{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-bottom:23px}
    .editor-actions{display:flex;flex-wrap:wrap;gap:9px}
    .editor-shell{background:#fff;border:1px solid rgba(70,45,5,.13);overflow:hidden;box-shadow:0 16px 45px rgba(46,29,3,.05)}
    .editor-toolbar{padding:12px 16px;background:#fffdf8;display:flex;align-items:center;gap:8px;flex-wrap:wrap;position:sticky;top:0;z-index:5;border-bottom:1px solid rgba(70,45,5,.1)}
    .tool{border:1px solid rgba(70,45,5,.22);background:#fff;padding:9px 12px;font:600 10px "Albert Sans";text-transform:uppercase;letter-spacing:1px;cursor:pointer}
    .tool:hover{border-color:#d4a857}.selection-note{margin-left:auto;color:#77694f;font-size:12px}
    .editor-frame{width:100%;min-height:700px;border:0;background:#fff;display:block;overflow:hidden}
    .hint{padding:11px 16px;background:#f7f4ee;color:#77694f;font-size:12px;line-height:1.5;border-bottom:1px solid rgba(70,45,5,.08)}
    .modal{display:none;position:fixed;inset:0;z-index:200;background:rgba(25,15,2,.86);backdrop-filter:blur(8px);padding:25px}
    .modal.open{display:flex;align-items:center;justify-content:center}.modal-card{width:min(1080px,100%);max-height:94vh;background:#fffdf8;display:flex;flex-direction:column;border-radius:14px;overflow:hidden;box-shadow:0 35px 100px rgba(0,0,0,.42)}
    .modal-head{display:flex;justify-content:space-between;align-items:center;padding:22px 26px;background:#2e1d03;color:#fff7ea}.modal-title{display:flex;align-items:center;gap:14px}.modal-title-icon{width:44px;height:44px;display:grid;place-items:center;border-radius:50%;background:#d4a857;color:#462d05;font-size:20px}.modal-head h3{margin:0;font:400 29px "Instrument Serif"}.modal-head p{margin:4px 0 0;color:#cdbd9f;font-size:11px}.modal-head .tool{background:transparent;color:#fff7ea;border-color:rgba(255,255,255,.25)}
    .modal-body{padding:24px;overflow:auto;background:linear-gradient(45deg,#f2eee6 25%,transparent 25%),linear-gradient(-45deg,#f2eee6 25%,transparent 25%),linear-gradient(45deg,transparent 75%,#f2eee6 75%),linear-gradient(-45deg,transparent 75%,#f2eee6 75%);background-size:24px 24px;background-position:0 0,0 12px,12px -12px,-12px 0}.crop-stage{min-height:420px;display:grid;place-items:center}.modal-body img{display:block;max-width:100%;max-height:66vh}.modal-actions{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:17px 24px;border-top:1px solid #ddd;background:#fff}.crop-note{color:#77694f;font-size:11px}
    @media(max-width:900px){.editor-head{display:block}.editor-actions{margin-top:18px}.editor-frame{min-height:520px}.selection-note{width:100%;margin:4px 0}.modal{padding:8px}.modal-actions{align-items:flex-start;flex-direction:column}.crop-stage{min-height:300px}}
    @media(max-width:600px){.editor-actions{display:grid;grid-template-columns:1fr}.editor-actions .btn{width:100%}.editor-toolbar{padding:10px}.editor-toolbar .tool{flex:1 1 calc(50% - 5px);min-height:44px;padding-inline:8px}.hint{padding:11px 12px}.modal-card{max-height:96dvh;border-radius:9px}.modal-head{padding:17px;align-items:flex-start}.modal-title-icon{width:38px;height:38px}.modal-head h3{font-size:24px}.modal-body{padding:12px}.crop-stage{min-height:240px}.modal-actions{padding:14px}.modal-actions>div{display:grid;grid-template-columns:1fr;width:100%;gap:8px}.modal-actions .btn{width:100%}.crop-note{line-height:1.5}.editor-shell{margin-inline:-1px}}
</style>
@endpush

@section('content')
<div class="editor-head">
    <div><span class="eyebrow">Visual page editor</span><h1 class="page-title">Edit {{ $page->title }}</h1><p class="subtitle">Edit text, replace images, reorder, duplicate, or delete any selected content division.</p></div>
    <div class="editor-actions"><button class="btn btn-outline" id="previewButton" type="button">Preview</button><button class="btn" id="saveButton" type="button">Update page</button></div>
</div>

<div class="editor-shell">
    <div class="editor-toolbar">
        <button class="tool" id="duplicateButton" type="button">Duplicate division</button>
        <button class="tool" id="imageButton" type="button">Replace selected image</button>
        <input id="imageInput" type="file" accept="image/png,image/jpeg,image/webp" hidden>
        <span class="selection-note" id="selectionNote">Select a division or image to begin</span>
    </div>
    <div class="hint">Selected divisions show edit, image, duplicate, drag, and delete controls directly on the page. Drag using the move handle and drop above or below another division.</div>
    <iframe class="editor-frame" id="editorFrame" scrolling="no" sandbox="allow-same-origin" src="{{ route('admin.pages.document',$page) }}" title="Visual editor"></iframe>
</div>

<div class="modal" id="cropModal">
    <div class="modal-card">
        <div class="modal-head"><div class="modal-title"><span class="modal-title-icon">✦</span><div><h3>Crop and position image</h3><p>Drag to reposition, resize the crop area, and apply when ready.</p></div></div><button class="tool" data-close-crop type="button">Close</button></div>
        <div class="modal-body"><div class="crop-stage"><img id="cropImage" alt="Crop preview"></div></div>
        <div class="modal-actions"><span class="crop-note">High-quality WebP output · Maximum 2200 × 2200px</span><div><button class="btn btn-outline" data-close-crop type="button">Cancel</button> <button class="btn" id="applyCrop" type="button">Apply cropped image</button></div></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(()=>{
    const frame=document.getElementById('editorFrame');
    const note=document.getElementById('selectionNote');
    const input=document.getElementById('imageInput');
    const sectionSelector='[data-element_type="container"],section,article,main>div';
    let selectedImage=null,selectedBackground=null,selectedSection=null,cropper=null,draggedSection=null;

    const icons={
        edit:'<svg viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16v4zM13.5 6.5l4 4"/></svg>',
        image:'<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M4 18l5-5 4 4 3-3 4 4"/></svg>',
        duplicate:'<svg viewBox="0 0 24 24"><rect x="8" y="8" width="12" height="12" rx="1"/><path d="M16 8V4H4v12h4"/></svg>',
        move:'<svg viewBox="0 0 24 24"><path d="M12 2v20M2 12h20M12 2l-3 3m3-3l3 3M12 22l-3-3m3 3l3-3M2 12l3-3m-3 3l3 3M22 12l-3-3m3 3l-3 3"/></svg>',
        remove:'<svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M7 7l1 14h8l1-14M10 11v6M14 11v6"/></svg>'
    };

    function doc(){return frame.contentDocument}
    function clearSelected(kind){doc().querySelectorAll('[data-cms-selected]').forEach(el=>{if(!kind||el.dataset.cmsSelected===kind)delete el.dataset.cmsSelected})}
    function fitFrame(){const d=doc();if(!d)return;d.documentElement.style.overflow='hidden';d.body.style.overflow='hidden';frame.style.height=Math.max(d.documentElement.scrollHeight,d.body.scrollHeight,700)+'px'}
    function makeEditable(root){root.querySelectorAll('h1,h2,h3,h4,h5,p,li,label,.elementor-button-text').forEach(el=>{el.contentEditable='true';el.dataset.cmsEditable='1'})}

    function duplicateSection(){
        if(!selectedSection)return Swal.fire('Select a division','Click inside the content division you want to duplicate.','info');
        const clone=selectedSection.cloneNode(true);clone.querySelector('.cms-division-actions')?.remove();clone.removeAttribute('data-cms-selected');clone.removeAttribute('draggable');selectedSection.after(clone);makeEditable(clone);selectedSection=clone;showControls(clone);fitFrame();note.textContent='Division duplicated — edit or drag the new copy';
    }

    async function deleteSection(section){
        const result=await Swal.fire({icon:'warning',title:'Delete this division?',text:'This removes the selected content division from the page. The change is published only after Update Page.',showCancelButton:true,confirmButtonText:'Delete division',confirmButtonColor:'#a43b32',cancelButtonColor:'#77694f'});
        if(!result.isConfirmed)return;section.remove();selectedSection=null;note.textContent='Division deleted — click Update Page to publish';fitFrame();
    }

    function chooseImage(section){
        if(!selectedImage&&section&&getComputedStyle(section).backgroundImage!=='none')selectedBackground=section;
        if(!selectedImage&&!selectedBackground)return Swal.fire('No image found','Click an image or select a division with a background image.','info');
        input.click();
    }

    function showControls(section,imageSelected=false){
        const d=doc();d.querySelectorAll('.cms-division-actions').forEach(el=>el.remove());
        if(getComputedStyle(section).position==='static'){section.style.position='relative';section.dataset.cmsPositioned='1'}
        const hasBackground=getComputedStyle(section).backgroundImage!=='none';
        const controls=d.createElement('div');controls.className='cms-division-actions';
        controls.innerHTML=`<button type="button" data-kind="edit" title="Edit division">${icons.edit}</button>${imageSelected||hasBackground?`<button type="button" data-kind="image" title="Change image">${icons.image}</button>`:''}<button type="button" data-kind="duplicate" title="Duplicate division">${icons.duplicate}</button><button type="button" data-kind="move" title="Drag and move division" draggable="true">${icons.move}</button><button type="button" data-kind="delete" title="Delete division">${icons.remove}</button>`;
        section.appendChild(controls);
        controls.querySelector('[data-kind="edit"]').onclick=e=>{e.stopPropagation();const editable=section.querySelector('[data-cms-editable]');editable?.focus();editable?.scrollIntoView({behavior:'smooth',block:'center'})};
        controls.querySelector('[data-kind="image"]')?.addEventListener('click',e=>{e.stopPropagation();chooseImage(section)});
        controls.querySelector('[data-kind="duplicate"]').onclick=e=>{e.stopPropagation();selectedSection=section;duplicateSection()};
        controls.querySelector('[data-kind="delete"]').onclick=e=>{e.stopPropagation();deleteSection(section)};
        const move=controls.querySelector('[data-kind="move"]');
        move.addEventListener('dragstart',e=>{e.stopPropagation();draggedSection=section;section.dataset.cmsDragging='1';e.dataTransfer.effectAllowed='move';e.dataTransfer.setData('text/plain','kshetram-division')});
        move.addEventListener('dragend',()=>{section.removeAttribute('data-cms-dragging');d.querySelectorAll('[data-cms-drop]').forEach(el=>el.removeAttribute('data-cms-drop'));draggedSection=null;fitFrame()});
    }

    function prepare(){
        const d=doc();if(!d)return;
        const style=d.createElement('style');style.dataset.cmsStyle='1';style.textContent=`
            [contenteditable="true"]:focus{outline:2px solid #d4a857!important;outline-offset:3px}
            [data-cms-selected="image"]{outline:4px solid #2b83d5!important;outline-offset:3px}
            [data-cms-selected="section"]{outline:3px dashed #d4a857!important;outline-offset:-3px}
            [data-cms-drop]{outline:4px solid #2b83d5!important;outline-offset:4px}
            [data-cms-dragging]{opacity:.45!important}
            .elementor-invisible{visibility:visible!important;opacity:1!important}
            .animated,.elementor-element{animation:none!important;transition:none!important}
            .elementor-606 .elementor-element.elementor-element-29c64995{background-image:url('/assets/uploads/2026/11/Luxury-Waterfront-Tower-at-Sunset-1-1-1-1-1-1.png')!important;background-position:center right!important;background-repeat:no-repeat!important;background-size:cover!important;filter:none!important;backdrop-filter:none!important}
            .elementor-606 .elementor-element.elementor-element-29c64995>.elementor-motion-effects-container{display:none!important}
            .cms-division-actions{position:absolute!important;z-index:999999!important;right:14px!important;top:0!important;transform:translateY(-50%)!important;display:flex!important;gap:6px!important;padding:7px!important;background:rgba(46,29,3,.97)!important;border:2px solid #d4a857!important;border-radius:12px!important;box-shadow:0 12px 32px rgba(0,0,0,.34)!important}
            .cms-division-actions button{display:grid!important;place-items:center!important;width:42px!important;height:40px!important;border:1px solid rgba(212,168,87,.45)!important;border-radius:8px!important;background:#fffdf8!important;color:#462d05!important;cursor:pointer!important;transition:transform .18s ease,background .18s ease!important;padding:0!important}
            .cms-division-actions button:hover{transform:translateY(-2px)!important;background:#e1a827!important}.cms-division-actions button[data-kind="delete"]{background:#fff1ef!important;color:#a43b32!important}.cms-division-actions button[data-kind="delete"]:hover{background:#a43b32!important;color:#fff!important}.cms-division-actions button[data-kind="move"]{cursor:grab!important}.cms-division-actions svg{width:20px!important;height:20px!important;fill:none!important;stroke:currentColor!important;stroke-width:1.8!important;stroke-linecap:round!important;stroke-linejoin:round!important}`;
        d.head.appendChild(style);makeEditable(d);
        d.addEventListener('click',e=>{
            if(e.target.closest('.cms-division-actions'))return;
            const img=e.target.closest('img');
            if(img){e.preventDefault();e.stopPropagation();clearSelected();selectedBackground=null;selectedImage=img;selectedSection=img.closest(sectionSelector)||img.parentElement;img.dataset.cmsSelected='image';selectedSection.dataset.cmsSelected='section';showControls(selectedSection,true);note.textContent='Image selected — use the image icon to replace it';return}
            const section=e.target.closest(sectionSelector);
            if(section){clearSelected();selectedImage=null;selectedBackground=null;selectedSection=section;section.dataset.cmsSelected='section';showControls(section);note.textContent='Division selected — edit, duplicate, move, or delete it'}
        },true);
        d.addEventListener('dragover',e=>{if(!draggedSection)return;const target=e.target.closest(sectionSelector);if(!target||target===draggedSection||draggedSection.contains(target))return;e.preventDefault();d.querySelectorAll('[data-cms-drop]').forEach(el=>el.removeAttribute('data-cms-drop'));target.dataset.cmsDrop='1';e.dataTransfer.dropEffect='move'});
        d.addEventListener('drop',e=>{if(!draggedSection)return;const target=e.target.closest(sectionSelector);if(!target||target===draggedSection||draggedSection.contains(target))return;e.preventDefault();const after=e.clientY>target.getBoundingClientRect().top+target.getBoundingClientRect().height/2;target.parentNode.insertBefore(draggedSection,after?target.nextSibling:target);d.querySelectorAll('[data-cms-drop]').forEach(el=>el.removeAttribute('data-cms-drop'));showControls(draggedSection);fitFrame();note.textContent='Division moved — click Update Page to publish'});
        d.documentElement.style.overflow='hidden';d.body.style.overflow='hidden';fitFrame();if(window.ResizeObserver)new ResizeObserver(fitFrame).observe(d.body);setTimeout(fitFrame,500);setTimeout(fitFrame,1500);
    }

    frame.addEventListener('load',prepare);window.addEventListener('resize',fitFrame);
    document.getElementById('duplicateButton').onclick=duplicateSection;
    document.getElementById('imageButton').onclick=()=>chooseImage(selectedSection);
    input.onchange=()=>{const file=input.files[0];if(!file)return;const reader=new FileReader();reader.onload=e=>{document.getElementById('cropImage').src=e.target.result;document.getElementById('cropModal').classList.add('open');cropper?.destroy();cropper=new Cropper(document.getElementById('cropImage'),{viewMode:1,autoCropArea:.88,responsive:true,background:false,center:true,guides:true,highlight:true})};reader.readAsDataURL(file)};
    document.querySelectorAll('[data-close-crop]').forEach(button=>button.onclick=()=>{document.getElementById('cropModal').classList.remove('open');cropper?.destroy();cropper=null;input.value='' });
    document.getElementById('applyCrop').onclick=async()=>{
        if(!cropper)return;const button=document.getElementById('applyCrop');button.disabled=true;
        const image=cropper.getCroppedCanvas({maxWidth:2200,maxHeight:2200,imageSmoothingQuality:'high'}).toDataURL('image/webp',.9);
        const response=await fetch('{{ route('admin.pages.upload') }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},body:JSON.stringify({image})});const data=await response.json();button.disabled=false;
        if(!response.ok)return Swal.fire('Upload failed',data.message||'Please try another image.','error');
        if(selectedImage){selectedImage.src=data.url;selectedImage.removeAttribute('srcset')}else if(selectedBackground){selectedBackground.style.backgroundImage=`url("${data.url}")`}
        document.getElementById('cropModal').classList.remove('open');cropper.destroy();cropper=null;input.value='';fitFrame();Swal.fire({icon:'success',title:'Image updated',text:'Click Update Page to publish the change.',timer:1900,showConfirmButton:false});
    };

    function serialize(){
        const clone=doc().documentElement.cloneNode(true);clone.querySelectorAll('[data-cms-style],.cms-division-actions').forEach(el=>el.remove());clone.querySelectorAll('[data-cms-editable]').forEach(el=>{el.removeAttribute('contenteditable');el.removeAttribute('data-cms-editable')});clone.querySelectorAll('[data-cms-selected],[data-cms-drop],[data-cms-dragging]').forEach(el=>{el.removeAttribute('data-cms-selected');el.removeAttribute('data-cms-drop');el.removeAttribute('data-cms-dragging');el.removeAttribute('draggable')});clone.querySelectorAll('[data-cms-positioned]').forEach(el=>{el.style.removeProperty('position');el.removeAttribute('data-cms-positioned')});clone.style.removeProperty('overflow');clone.querySelector('body')?.style.removeProperty('overflow');return '<!doctype html>'+clone.outerHTML;
    }

    document.getElementById('previewButton').onclick=()=>{const preview=window.open('','_blank','popup=yes,width=1440,height=900,scrollbars=yes,resizable=yes');if(!preview)return Swal.fire('Preview blocked','Please allow popups for this site and try again.','info');preview.document.open();preview.document.write(serialize());preview.document.close()};
    document.getElementById('saveButton').onclick=async function(){this.disabled=true;const response=await fetch('{{ route('admin.pages.update',$page) }}',{method:'PUT',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},body:JSON.stringify({content_html:serialize()})});const data=await response.json();this.disabled=false;if(response.ok){Swal.fire({icon:'success',title:'Page updated',text:data.message,confirmButtonColor:'#462d05'}).then(()=>location.href='{{ route('admin.pages.show',$page) }}')}else Swal.fire('Update failed',data.message||'Please try again.','error')};
})();
</script>
@endpush
