import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Ensure axios sends CSRF token
try{
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    if (token) window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
}catch(e){/* ignore */}

window.resumeAI = {
    async post(url, data){
        try{
            const res = await window.axios.post(url, data, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            return res.data;
        }catch(err){
            console.error(err);
            return { error: err.response?.data?.message || 'Request failed' };
        }
    },
    async summary(url, data){ return this.post(url, data); },
    async recommend(url, data){ return this.post(url, data); },
    async score(url, data){ return this.post(url, data); }
};

window.showAIResult = function(title, body){
    let modal = document.getElementById('aiModal');
    if (!modal) return alert(body || title);
    modal.querySelector('.modal-title').innerText = title || 'AI Result';
    modal.querySelector('.modal-body').innerText = body || '';
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
};

// AI Workspace UI (opens inline slide-over)
window.AIWorkspace = (function(){
    const overlayId = 'aiWorkspaceOverlay';
    const overlay = document.getElementById(overlayId);
    const aiPrompt = () => document.getElementById('aiPrompt');
    const aiResultContent = () => document.getElementById('aiResultContent');
    const aiHistoryEl = () => document.getElementById('aiHistory');
    const aiTemp = () => document.getElementById('aiTemp');
    const tempVal = () => document.getElementById('tempVal');
    const aiModel = () => document.getElementById('aiModel');
    const aiMaxTokens = () => document.getElementById('aiMaxTokens');
    const aiBusy = () => document.getElementById('aiBusy');

    function open(){ if(overlay) { overlay.classList.remove('hidden'); overlay.setAttribute('aria-hidden','false'); renderHistory(); } }
    function close(){ if(overlay) { overlay.classList.add('hidden'); overlay.setAttribute('aria-hidden','true'); } }

    function setBusy(v){ const el = aiBusy(); if(el) el.style.display = v? 'inline-block':'none'; }

    async function post(endpoint, payload){
        try{
            setBusy(true);
            const res = await window.resumeAI.post(endpoint, payload);
            setBusy(false);
            return res;
        }catch(e){ setBusy(false); console.error(e); alert('AI request failed'); return null; }
    }

    async function handleAction(action){
        const promptEl = aiPrompt();
        const prompt = promptEl ? promptEl.value.trim() : '';
        if(!prompt && action !== 'score') return alert('Please provide prompt or paste resume text.');

        const payload = {
            prompt,
            model: aiModel()? aiModel().value : 'gemini-pro',
            temperature: aiTemp() ? parseFloat(aiTemp().value) : 0.3,
            max_tokens: aiMaxTokens() ? parseInt(aiMaxTokens().value,10) : 250,
            action
        };

        // pick endpoint
        let endpoint = overlay.dataset.summaryEndpoint;
        if(action === 'recommend') endpoint = overlay.dataset.recommendEndpoint;
        if(action === 'score') endpoint = overlay.dataset.scoreEndpoint;

        const data = await post(endpoint, payload);
        if(!data) return;

        const result = data.result || data.summary || data.recommendations || (data.score ? ('ATS Score: '+data.score) : JSON.stringify(data));
        if(aiResultContent()) aiResultContent().innerText = result;
        saveHistory({ action, prompt, result, ts: Date.now() });
    }

    function saveHistory(item){
        const key = 'ai_workspace_history_v1';
        const cur = JSON.parse(localStorage.getItem(key) || '[]');
        cur.unshift(item);
        if(cur.length>50) cur.pop();
        localStorage.setItem(key, JSON.stringify(cur));
        renderHistory();
    }

    function renderHistory(){
        const key = 'ai_workspace_history_v1';
        const items = JSON.parse(localStorage.getItem(key) || '[]');
        const container = aiHistoryEl();
        if(!container) return;
        container.innerHTML = '';
        items.forEach(it=>{
            const d = document.createElement('div');
            d.className = 'p-2 rounded bg-white border cursor-pointer hover:shadow-sm';
            d.innerHTML = `<div class="text-xs text-muted">${new Date(it.ts).toLocaleString()}</div><div class="font-medium text-sm">${it.action}</div><div class="text-sm truncate">${it.prompt}</div>`;
            d.addEventListener('click', ()=>{ if(aiPrompt()) aiPrompt().value = it.prompt; if(aiResultContent()) aiResultContent().innerText = it.result; });
            container.appendChild(d);
        });
    }

    async function applyToOpenResume(){
        const id = window.resumeData && window.resumeData.id ? window.resumeData.id : null;
        if(!id) return alert('No open resume detected. Open a resume page to apply.');
        const content = aiResultContent() ? aiResultContent().innerText : '';
        if(!content) return alert('No generated content to apply');
        try{
            const url = `/resumes/${id}`;
            const res = await axios.put(url, { summary: content });
            if(res.status === 200) alert('Applied to resume successfully');
        }catch(e){ console.error(e); alert('Failed to apply to resume'); }
    }

    // wire UI
    document.querySelectorAll('.ai-action-btn').forEach(b=> b.addEventListener('click', ()=> handleAction(b.dataset.action)));
    document.querySelectorAll('.template-btn').forEach(b=> b.addEventListener('click', ()=>{ if(aiPrompt()) aiPrompt().value = b.dataset.prompt; }));
    document.getElementById('closeAIWorkspace')?.addEventListener('click', close);
    document.getElementById('copyOutput')?.addEventListener('click', ()=>{
        if(aiResultContent()) navigator.clipboard.writeText(aiResultContent().innerText).then(()=>alert('Copied'));
    });
    document.getElementById('regenerateBtn')?.addEventListener('click', ()=> handleAction('generate'));
    document.getElementById('useAsSummary')?.addEventListener('click', applyToOpenResume);
    document.getElementById('applyToResumeBtn')?.addEventListener('click', applyToOpenResume);
    document.getElementById('saveSnippetBtn')?.addEventListener('click', ()=>{
        const snippet = aiResultContent() ? aiResultContent().innerText : (aiPrompt()? aiPrompt().value : '');
        if(!snippet) return alert('Nothing to save');
        const key = 'ai_snippets_v1';
        const cur = JSON.parse(localStorage.getItem(key) || '[]');
        cur.unshift({ text: snippet, ts: Date.now() });
        localStorage.setItem(key, JSON.stringify(cur));
        alert('Snippet saved locally');
    });

    document.getElementById('aiTemp')?.addEventListener('input', ()=>{ const v = document.getElementById('aiTemp').value; tempVal()?.innerText = v; });

    return { open, close, handleAction, applyToOpenResume };
})();

// wire up open/close
document.getElementById('openAIWorkspace')?.addEventListener('click', ()=> window.AIWorkspace.open());
document.addEventListener('click', function(e){ if(e.target.matches('#closeAIWorkspace') || e.target.closest('#closeAIWorkspace')) window.AIWorkspace.close(); });

