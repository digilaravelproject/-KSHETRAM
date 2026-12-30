let packagesChanged = false;
const packageSelector = '.elementor-element-b1a397a';

// Keep the Elementor classes for styling, with unique widget IDs for clones.
function assignWidgetIds(root) {
    for (const el of [root, ...root.querySelectorAll('[data-id]')]) {
        el.dataset.id = Math.random().toString(16).slice(2,10);
    }
}

function buildPackages(section, grid) {
    const group = groupNode('Packages · Homepage and Packages page');
    const cards = [...grid.children].filter(el => el.matches('.e-con'));
    const refresh = () => {
        packagesChanged = true;
        markDirty();
        syncBlankPreview(section);
        const labels = [...grid.querySelectorAll(':scope > .e-con:not([data-package-active="0"])')].map(card =>
            [card.querySelector('p'), card.querySelector('h3')].map(el => el?.textContent.trim()).filter(Boolean).join(' – ')
        ).filter(Boolean);
        doc().querySelectorAll('#form-field-enq_package,#form-field-pay_package').forEach(select => {
            select.replaceChildren(...labels.map(label => new Option(label, label)));
        });
    };
    cards.forEach((card, i) => {
        const panel = document.createElement('div');
        panel.className = 'point-card';
        panel.innerHTML = '<div class="point-card-head"><button type="button" class="point-card-title">Package '+(i+1)+'</button><button type="button" class="remove-point">Delete package</button></div><div class="point-card-body"></div>';
        panel.querySelector('.point-card-title').onclick = () => card.scrollIntoView({block:'center'});
        const status = document.createElement('label');
        status.innerHTML = '<input type="checkbox" style="width:auto"> Active';
        const toggle = status.firstElementChild;
        toggle.checked = card.dataset.packageActive !== '0';
        toggle.onchange = () => {
            card.dataset.packageActive = toggle.checked ? '1' : '0';
            refresh();
        };
        panel.firstElementChild.prepend(status);
        panel.querySelector('.remove-point').onclick = async () => {
            const result = await Swal.fire({title:'Delete this package from both pages?', text:card.querySelector('h3')?.textContent, showCancelButton:true, confirmButtonText:'Delete'});
            if (!result.isConfirmed) return;
            card.remove();
            refresh();
            buildFields(section);
        };
        function field(label, el, link = false) {
            if (!el) return;
            const wrap = document.createElement('div');
            wrap.className = 'control';
            const caption = document.createElement('label');
            caption.textContent = label;
            const input = document.createElement(label === 'Description' ? 'textarea' : 'input');
            input.value = link ? el.getAttribute('href') || '' : readFieldText(el);
            input.oninput = () => {
                if (link) el.setAttribute('href', input.value);
                else writeFieldText(el, input.value);
                refresh();
            };
            wrap.append(caption, input);
            panel.lastElementChild.append(wrap);
        }
        const labels = ['Code','Name','Description','Amount label','Amount','Validity label','Validity','Downloads label'];
        card.querySelectorAll('.elementor-heading-title,.elementor-widget-text-editor').forEach((el,j) => field(labels[j] || 'Text',el));
        card.querySelectorAll('a').forEach((a,j) => {
            const label = a.matches('.elementor-button') ? 'Button' : 'Download';
            field(label+' text', a.querySelector('.elementor-icon-list-text,.elementor-button-text'));
            field(label+' URL', a, true);
        });
        group.append(panel);
    });
    const add = document.createElement('button');
    add.type = 'button';
    add.className = 'add-photo-card';
    add.textContent = '+ Add package';
    add.onclick = () => {
        const card = document.getElementById('packageTemplate').content.querySelector(packageSelector+' > .e-con').cloneNode(true);
        assignWidgetIds(card);
        card.classList.remove('elementor-invisible');
        const used = new Set(cards.map(c => c.querySelector('p')?.textContent.trim()));
        let n = 1;
        while (used.has('KRT'+String(n).padStart(3,'0'))) n++;
        card.querySelector('p').textContent = 'KRT'+String(n).padStart(3,'0');
        card.querySelector('h3').textContent = 'New package';
        grid.append(card);
        refresh();
        buildFields(section);
        card.scrollIntoView({block:'center'});
        drawerBody.querySelectorAll('.point-card')[cards.length]?.querySelector('input')?.focus();
    };
    group.append(add);
    drawerBody.append(group);
}
