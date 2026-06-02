<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>localhost:8080</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-6 font-sans">

    <div class="w-full max-w-md bg-slate-800 rounded-2xl shadow-2xl border border-slate-700/50 p-8 space-y-6 transition-all duration-300 hover:shadow-cyan-500/10 hover:border-slate-700">
        
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-cyan-500/10 text-cyan-400 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.24.825-3.286Zm0 0" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-white">Security Gateway</h1>
            <p class="text-sm text-slate-400">CSRF & XSS Mitigation Testing Module</p>
        </div>

        <hr class="border-slate-700/50" />

        <form action="<?= base_url('/') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            
            <div class="space-y-2">
                <label for="user_input" class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Secure Text Entry
                </label>
                <input 
                    type="text" 
                    id="user_input"
                    name="user_input" 
                    placeholder="Test your payloads here..."
                    class="w-full bg-slate-900/60 border border-slate-700 rounded-xl px-4 py-3 text-slate-200 placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all text-sm"
                    required
                    autocomplete="off"
                >
            </div>

            <button 
                type="submit" 
                class="w-full bg-cyan-600 hover:bg-cyan-500 text-white font-medium text-sm py-3 px-4 rounded-xl transition-all active:scale-[0.98] shadow-lg shadow-cyan-600/20 cursor-pointer"
            >
                Execute Secure Submission
            </button>
        </form>

        <?php if (request()->getPost('user_input') !== null): ?>
            <div class="space-y-2 pt-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Sanitized Context Output
                </span>
                <div class="w-full bg-slate-900/40 border border-slate-700/60 rounded-xl p-4 min-h-[52px] flex items-center">
                    <p class="text-sm font-mono text-cyan-300 break-all w-full">
                        <span class="text-slate-500 mr-1 select-none">Result:</span>
                        <?= esc(request()->getPost('user_input')) ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>