const userId = parseInt(document.body.dataset.userId, 10);
const toast  = document.getElementById('toast');

function notify(msg, isError = false) {
    toast.textContent = msg;
    toast.style.background = isError ? '#e23b3b' : '#1a2238';
    toast.hidden = false;
    clearTimeout(notify._t);
    notify._t = setTimeout(() => { toast.hidden = true; }, 2000);
}

async function api(method, resource, id, payload) {
    const url  = `api/index.php?resource=${resource}` + (id ? `&id=${id}` : '');
    const opts = { method, headers: { 'Content-Type': 'application/json' } };
    if (payload) opts.body = JSON.stringify(payload);
    const res  = await fetch(url, opts);
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.error || 'Request failed');
    return data;
}

function readForm(form) {
    const data = {};
    for (const [key, val] of new FormData(form)) {
        if (key.endsWith('[]')) {
            const k = key.slice(0, -2);
            (data[k] ||= []).push(val);
        } else {
            data[key] = val;
        }
    }
    return data;
}

function removeEntry(form) {
    form.classList.add('removing');
    setTimeout(() => form.remove(), 200);
}

document.querySelector('[data-form="profile"]').addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        await api('PUT', 'profile', null, { ...readForm(e.currentTarget), id: userId });
        notify('Profile saved');
    } catch (err) {
        notify(err.message, true);
    }
});

document.querySelectorAll('section[data-section]').forEach((section) => {
    const resource = section.dataset.section;
    const list     = section.querySelector('[data-list]');
    const addBtn   = section.querySelector('[data-action="add"]');

    addBtn.addEventListener('click', () => {
        const tpl  = document.getElementById('tpl-' + addBtn.dataset.kind);
        const node = tpl.content.firstElementChild.cloneNode(true);
        list.prepend(node);
        bindEntry(node, resource);
        node.querySelector('input, select')?.focus();
    });

    list.querySelectorAll('.entry').forEach(entry => bindEntry(entry, resource));
});

function bindEntry(form, resource) {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id   = form.dataset.id ? parseInt(form.dataset.id, 10) : null;
        const data = { ...readForm(form), user_id: userId };
        try {
            if (id) {
                await api('PUT', resource, id, data);
                notify('Updated');
            } else {
                const result = await api('POST', resource, null, data);
                form.dataset.id = result.id;
                form.classList.remove('is-new');
                notify('Created');
            }
        } catch (err) {
            notify(err.message, true);
        }
    });

    form.querySelector('[data-action="delete"]').addEventListener('click', async () => {
        const id = form.dataset.id ? parseInt(form.dataset.id, 10) : null;
        if (!id) { removeEntry(form); return; }
        if (!confirm('Delete this entry?')) return;
        try {
            await api('DELETE', resource, id);
            removeEntry(form);
            notify('Deleted');
        } catch (err) {
            notify(err.message, true);
        }
    });
}
