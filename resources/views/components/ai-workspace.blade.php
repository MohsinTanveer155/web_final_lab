<div id="aiWorkspaceOverlay" class="hidden fixed inset-0 z-50 bg-black/50 p-6" aria-hidden="true">
  <div class="ai-panel max-w-6xl mx-auto bg-white rounded-2xl shadow-2xl grid grid-cols-12 gap-6 h-[85vh]" role="dialog" aria-modal="true" aria-labelledby="aiWorkspaceTitle">
    <div class="col-span-12 flex items-center justify-between p-4 border-b">
      <div class="flex items-center gap-3">
        <h2 id="aiWorkspaceTitle" class="text-lg font-semibold">AI Resume Builder</h2>
        <span class="text-sm text-muted">Professional assistant for summaries, skills, ATS checks and more</span>
      </div>
      <div class="flex items-center gap-3">
        <button id="saveSnippetBtn" class="btn-secondary text-sm">Save Snippet</button>
        <button id="applyToResumeBtn" class="btn-primary text-sm">Apply to open resume</button>
        <button id="closeAIWorkspace" class="btn-ghost">Close</button>
      </div>
    </div>

    <!-- Left: Controls / Templates -->
    <aside class="col-span-12 lg:col-span-3 p-6 overflow-auto">
      <div class="mb-4">
        <label class="text-xs text-muted">Model</label>
        <select id="aiModel" class="mt-1 w-full rounded-md border p-2 text-sm">
          <option value="gemini-pro">Gemini Pro</option>
          <option value="openai-gpt">OpenAI GPT</option>
        </select>
      </div>

      <div class="mb-4">
        <label class="text-xs text-muted">Temperature <span id="tempVal" class="font-medium">0.3</span></label>
        <input id="aiTemp" type="range" min="0" max="1" step="0.05" value="0.3" class="w-full" />
      </div>

      <div class="mb-4">
        <label class="text-xs text-muted">Max tokens</label>
        <input id="aiMaxTokens" type="number" min="50" max="2000" value="250" class="w-full rounded-md border p-2 text-sm" />
      </div>

      <div class="mb-3">
        <label class="text-xs text-muted">Prompt templates</label>
        <div class="mt-2 space-y-2">
          <button class="template-btn btn-ghost w-full text-left text-sm" data-prompt="Generate a concise professional resume summary from the following information:">Summary</button>
          <button class="template-btn btn-ghost w-full text-left text-sm" data-prompt="Suggest key technical skills and certifications to improve this resume:">Recommend skills</button>
          <button class="template-btn btn-ghost w-full text-left text-sm" data-prompt="Rewrite the following bullet points to be achievement-focused and quantified:">Rewrite bullets</button>
        </div>
      </div>

      <div class="mt-4">
        <label class="text-xs text-muted">Examples / Notes</label>
        <textarea id="aiPrompt" placeholder="Paste resume text or write a prompt" class="w-full mt-2 h-36 rounded-md border p-3 text-sm"></textarea>
      </div>

      <div class="mt-4 grid grid-cols-1 gap-2">
        <button class="ai-action-btn btn-primary" data-action="generate">Generate</button>
        <button class="ai-action-btn btn-secondary" data-action="improve">Improve</button>
        <button class="ai-action-btn btn-secondary" data-action="rewrite">Rewrite</button>
        <button class="ai-action-btn btn-secondary" data-action="grammar">Grammar check</button>
        <button class="ai-action-btn btn-secondary" data-action="recommend">Recommend skills</button>
        <button class="ai-action-btn btn-secondary" data-action="score">ATS score</button>
      </div>

      <div class="mt-6 text-xs text-muted">Tip: Use the templates to quickly fill the prompt. Adjust temperature for creativity.</div>
    </aside>

    <!-- Center: Results -->
    <section class="col-span-12 lg:col-span-6 p-6 overflow-auto">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="font-semibold">Output</h3>
          <div class="text-xs text-muted">Preview generated text and apply to resumes</div>
        </div>
        <div class="flex items-center gap-2">
          <button id="copyOutput" class="btn-secondary">Copy</button>
          <button id="downloadOutput" class="btn-secondary">Download</button>
        </div>
      </div>

      <div id="aiResultContent" class="prose max-w-none text-sm p-4 rounded-lg border h-[58vh] overflow-auto bg-white"></div>

      <div class="mt-4 flex items-center gap-3">
        <button id="regenerateBtn" class="btn-primary">Regenerate</button>
        <button id="useAsSummary" class="btn-secondary">Use as resume summary</button>
        <div id="aiBusy" class="text-sm text-muted" style="display:none">Processing…</div>
      </div>
    </section>

    <!-- Right: Suggestions & History -->
    <aside class="col-span-12 lg:col-span-3 p-6 overflow-auto border-l">
      <h4 class="font-semibold mb-3">Suggestions</h4>
      <div class="space-y-2 text-sm mb-4">
        <div class="p-3 rounded bg-gray-50">Use action verbs and metrics.</div>
        <div class="p-3 rounded bg-gray-50">Keep summary under 5 lines.</div>
        <div class="p-3 rounded bg-gray-50">Match keywords from target job.</div>
      </div>

      <h4 class="font-semibold mb-3">History</h4>
      <div id="aiHistory" class="space-y-2 text-sm">
        <!-- history items populated by JS -->
      </div>
    </aside>
  </div>

  <script>
    const overlay = document.getElementById('aiWorkspaceOverlay');
    overlay.dataset.summaryEndpoint = "{{ route('ai.summary') }}";
    overlay.dataset.recommendEndpoint = "{{ route('ai.recommendations') }}";
    overlay.dataset.scoreEndpoint = "{{ route('ai.score') }}";
  </script>
</div>