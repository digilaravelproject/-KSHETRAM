function buildFaqs(section, accordion) {
    const group = groupNode('Frequently asked questions');
    const items = [...accordion.querySelectorAll('.elementor-accordion-item')];
    function update() {
        [...accordion.children].forEach((item,i) => {
            const title = item.querySelector('.elementor-tab-title');
            const answer = item.querySelector('.elementor-tab-content');
            const key = accordion.closest('[data-id]').dataset.id+'-'+(i+1);
            title.id = 'elementor-tab-title-'+key;
            answer.id = 'elementor-tab-content-'+key;
            title.dataset.tab = answer.dataset.tab = i+1;
            title.setAttribute('aria-controls',answer.id);
            answer.setAttribute('aria-labelledby',title.id);
        });
        markDirty();
        buildFields(section);
    }
    items.forEach((item,i) => {
        const panel = document.createElement('div');
        panel.className = 'point-card';
        panel.innerHTML = '<div class="point-card-head">FAQ '+(i+1)+'<button type="button" class="remove-point">Delete FAQ</button></div><div class="point-card-body"><label>Question</label><input type="text"><label>Answer</label><textarea rows="4"></textarea></div>';
        const title = item.querySelector('.elementor-accordion-title');
        const answer = item.querySelector('.elementor-tab-content');
        const question = panel.querySelector('input'), field = panel.querySelector('textarea');
        question.value = title.textContent.trim();
        field.value = readFieldText(answer);
        question.oninput = () => { title.textContent = question.value; markDirty() };
        field.oninput = () => {
            const p = doc().createElement('p');
            p.textContent = field.value;
            p.style.whiteSpace = 'pre-line';
            answer.replaceChildren(p);
            markDirty();
        };
        panel.querySelector('button').onclick = async () => {
            if (!(await Swal.fire({title:'Delete this FAQ?',text:question.value,showCancelButton:true,confirmButtonText:'Delete'})).isConfirmed) return;
            item.remove();
            update();
        };
        group.append(panel);
    });
    const add = document.createElement('button');
    add.className = 'add-photo-card';
    add.type = 'button';
    add.textContent = '+ Add FAQ';
    add.onclick = () => {
        const item = document.getElementById('faqTemplate').content.firstElementChild.cloneNode(true);
        item.querySelector('.elementor-accordion-title').textContent = 'New question';
        item.querySelector('.elementor-tab-content p').textContent = 'Add your answer here.';
        accordion.append(item);
        update();
        drawerBody.querySelectorAll('.point-card input')[items.length]?.focus();
    };
    group.append(add);
    drawerBody.append(group);
}

function buildIcons(section) {
    const icons = [...section.el.querySelectorAll('.elementor-widget-icon .elementor-icon')];
    if (!icons.length) return;
    const group = groupNode('Icons');
    icons.forEach((icon,i) => {
        const row = document.createElement('div');
        row.className = 'control';
        const label = icon.closest('.e-con')?.querySelector('.elementor-heading-title')?.textContent.trim();
        row.innerHTML = '<label>'+esc(label || 'Icon '+(i+1))+'</label><select><option value="">Choose an icon</option></select><input aria-label="Upload custom icon" type="file" accept="image/png,image/jpeg,image/webp">';
        const select = row.querySelector('select');
        const presets = document.getElementById('iconTemplate').content.querySelectorAll('.elementor-widget-icon svg');
        presets.forEach((svg,j) => select.add(new Option(svg.closest('.e-con').querySelector('.elementor-heading-title').textContent.trim(),j)));
        function replace(node) {
            icon.replaceChildren(node);
            markDirty();
        }
        select.onchange = () => {
            if (select.value !== '') replace(presets[select.value].cloneNode(true));
        };
        row.querySelector('input').onchange = async event => {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = async () => {
                try {
                    const response = await fetch('{{ route('admin.pages.upload') }}', {
                        method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},
                        body:JSON.stringify({image:reader.result})
                    });
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message);
                    const img = doc().createElement('img');
                    img.alt = '';
                    img.src = data.url;
                    replace(img);
                    select.value = '';
                } catch (error) {
                    Swal.fire('Icon upload failed',error.message,'error');
                }
            };
            reader.readAsDataURL(file);
        };
        group.append(row);
    });
    drawerBody.append(group);
}
