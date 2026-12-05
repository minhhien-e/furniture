async function loadIncludes(root = document) {
    const elements = Array.from(root.querySelectorAll('[data-include]'));
    await Promise.all(
        elements.map(async (el) => {
            const path = el.getAttribute('data-include');
            if (!path) return;

            try {
                const res = await fetch(path);
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                const template = document.createElement('template');
                template.innerHTML = (await res.text()).trim();
                await loadIncludes(template.content);
                el.replaceWith(template.content);
            } catch (err) {
                console.error(`Không thể load "${path}":`, err);
            }
        })
    );
}

document.addEventListener('DOMContentLoaded', () => loadIncludes());
