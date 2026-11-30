@if (isset($moduleGroups) && $moduleGroups->isNotEmpty() && Route::has('useraccess.menu.update'))
    <form class="ua-menu-sequence" method="POST" action="{{ route('useraccess.menu.update', $moduleGroups->first()->id) }}">
        @csrf
        @method('PUT')
        <div class="ua-sequence-card-header">
            <div>
                <h2 class="ua-sequence-title">Arrange main menus</h2>
                <p>Drag a handle or use the arrows. Save when you're ready.</p>
            </div>
            <span class="ua-sequence-count">{{ $moduleGroups->count() }} modules</span>
        </div>
        @error('module_order')
            <p role="alert" class="ua-sequence-error">{{ $message }}</p>
        @enderror
        @error('module_order.*')
            <p role="alert" class="ua-sequence-error">{{ $message }}</p>
        @enderror
        <div class="ua-sequence-columns" aria-hidden="true"><span>POSITION / MODULE</span><span>MOVE</span></div>
        <ol class="ua-sequence-list" aria-label="Main menu order">
            @foreach ($moduleGroups as $module)
                <li class="ua-sequence-row" data-module-row>
                    <button type="button" class="ua-sequence-handle" aria-label="Drag {{ $module->module_label }} or use arrow keys" title="Drag or use arrow keys">
                        <svg width="16" height="22" viewBox="0 0 16 22" fill="currentColor" aria-hidden="true"><circle cx="5" cy="5" r="1.6"/><circle cx="11" cy="5" r="1.6"/><circle cx="5" cy="11" r="1.6"/><circle cx="11" cy="11" r="1.6"/><circle cx="5" cy="17" r="1.6"/><circle cx="11" cy="17" r="1.6"/></svg>
                    </button>
                    <span class="ua-sequence-position" data-position>{{ $loop->iteration }}</span>
                    <span class="ua-sequence-label">{{ $module->module_label }}</span>
                    <input type="hidden" name="module_order[]" value="{{ $module->module_label }}">
                    <button type="button" data-move="up" aria-label="Move {{ $module->module_label }} up">↑</button>
                    <button type="button" data-move="down" aria-label="Move {{ $module->module_label }} down">↓</button>
                </li>
            @endforeach
        </ol>
        <div class="ua-sequence-actions">
            <span data-sequence-status role="status" aria-live="polite">Sequence is up to date.</span>
            <div class="ua-sequence-action-buttons">
                <button type="button" data-reset disabled>Reset changes</button>
                <button type="submit" class="ua-sequence-save" disabled>Save sequence</button>
            </div>
        </div>
    </form>
    @once
        @push('styles')
            <style>
                .ua-menu-sequence { border: 1px solid var(--ua-border); border-radius: 12px; background: var(--ua-surface); overflow: hidden; box-shadow: 0 3px 14px #0f172a06; }
                .ua-sequence-card-header { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 22px 24px; }
                .ua-sequence-title { font-size: 16px; font-weight: 700; margin: 0 0 6px; line-height: 1.4; }
                .ua-sequence-card-header p { font-size: 13px; color: var(--ua-muted); margin: 0; }
                .ua-sequence-count { color: #6366f1; background: #6366f112; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; white-space: nowrap; }
                .ua-sequence-columns { display: flex; justify-content: space-between; padding: 10px 30px; border-top: 1px solid var(--ua-border); border-bottom: 1px solid var(--ua-border); background: var(--ua-soft); font-size: 10px; font-weight: 700; letter-spacing: .08em; color: var(--ua-muted); }
                .ua-sequence-list { list-style: none; padding: 10px 16px; margin: 0; max-height: min(58vh, 600px); min-height: 80px; overflow-y: auto; overscroll-behavior: contain; }
                .ua-sequence-row { display: flex; align-items: center; gap: 12px; border: 1px solid transparent; border-radius: 8px; padding: 10px; margin: 4px 0; background: var(--ua-surface); transition: background .15s, border-color .15s; }
                .ua-sequence-row:hover { background: var(--ua-soft); border-color: var(--ua-border); }
                .ua-sequence-row.is-dragging { background: #6366f110; border-color: #818cf8; box-shadow: 0 3px 12px #6366f11a; }
                .ua-sequence-position { display: inline-flex; flex-shrink: 0; justify-content: center; align-items: center; min-width: 32px; height: 32px; border-radius: 7px; background: var(--ua-soft); color: var(--ua-muted); font-size: 12px; font-weight: 700; font-variant-numeric: tabular-nums; }
                .ua-sequence-label { flex: 1; overflow-wrap: anywhere; font-size: 14px; font-weight: 600; }
                .ua-menu-sequence button { display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--ua-border); border-radius: 7px; min-height: 34px; padding: 6px 11px; font-size: 13px; font-weight: 600; color: var(--ua-text); background: var(--ua-surface); cursor: pointer; }
                .ua-menu-sequence button:disabled { opacity: .45; cursor: default; }
                .ua-menu-sequence button:focus-visible { outline: 2px solid #6366f1; outline-offset: 2px; }
                .ua-menu-sequence .ua-sequence-handle { cursor: grab; touch-action: none; user-select: none; border-color: transparent; background: transparent; color: var(--ua-muted); padding: 4px; }
                .ua-menu-sequence .ua-sequence-handle:active { cursor: grabbing; }
                .ua-sequence-actions { position: sticky; bottom: 0; display: flex; justify-content: space-between; gap: 12px; align-items: center; flex-wrap: wrap; padding: 16px 24px; border-top: 1px solid var(--ua-border); background: var(--ua-surface); }
                .ua-sequence-action-buttons { display: flex; gap: 10px; }
                .ua-sequence-actions [role="status"] { color: var(--ua-muted); font-size: 12px; }
                .ua-menu-sequence .ua-sequence-save { background: #4338ca; color: #fff; border-color: #4338ca; }
                .ua-sequence-error { color: #dc2626; background: #ef444410; padding: 12px 16px; margin: 0 24px 16px; border-radius: 8px; font-size: 13px; }
                @media (max-width: 600px) { .ua-sequence-card-header { padding: 18px 16px; align-items: flex-start; } .ua-sequence-list { padding: 8px; } .ua-sequence-row { gap: 8px; padding: 10px 4px; } .ua-sequence-actions { padding: 14px 16px; } .ua-sequence-action-buttons { width: 100%; justify-content: flex-end; } }
            </style>
        @endpush
        @push('scripts')
            <script>
                (() => {
                    document.querySelectorAll('.ua-menu-sequence').forEach(form => {
                        const list = form.querySelector('.ua-sequence-list');
                        const original = Array.from(list.children);
                        const save = form.querySelector('[type="submit"]');
                        const reset = form.querySelector('[data-reset]');
                        const status = form.querySelector('[data-sequence-status]');
                        let dragging = null;
                        let dragStartOrder = null;
                        const refresh = () => {
                            const rows = Array.from(list.children);
                            rows.forEach((row, index) => {
                                row.querySelector('[data-position]').textContent = index + 1;
                                row.querySelector('[data-move="up"]').disabled = index === 0;
                                row.querySelector('[data-move="down"]').disabled = index === rows.length - 1;
                            });
                            const changed = rows.some((row, index) => row !== original[index]);
                            save.disabled = reset.disabled = !changed;
                            status.textContent = changed ? 'Unsaved sequence changes.' : 'Sequence is up to date.';
                        };
                        const move = (row, direction) => {
                            const sibling = direction === 'up' ? row.previousElementSibling : row.nextElementSibling;
                            if (!sibling) return;
                            list.insertBefore(row, direction === 'up' ? sibling : sibling.nextElementSibling);
                            refresh();
                        };
                        list.addEventListener('click', event => {
                            const button = event.target.closest('[data-move]');
                            if (button) move(button.closest('[data-module-row]'), button.dataset.move);
                        });
                        list.addEventListener('keydown', event => {
                            if (!event.target.closest('.ua-sequence-handle')) return;
                            if (event.key === 'ArrowUp' || event.key === 'ArrowDown') {
                                event.preventDefault();
                                move(event.target.closest('[data-module-row]'), event.key === 'ArrowUp' ? 'up' : 'down');
                                event.target.focus();
                            }
                        });
                        list.addEventListener('pointerdown', event => {
                            const handle = event.target.closest('.ua-sequence-handle');
                            if (!handle || event.button !== 0 || !event.isPrimary) return;
                            dragging = handle.closest('[data-module-row]');
                            dragStartOrder = Array.from(list.children);
                            dragging.classList.add('is-dragging');
                            // Capture on the stationary list, since moving the row
                            // can release capture from a handle inside that row.
                            list.setPointerCapture(event.pointerId);
                        });
                        list.addEventListener('pointermove', event => {
                            if (!dragging) return;
                            event.preventDefault();
                            const target = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-module-row]');
                            if (target && target !== dragging && target.parentElement === list) {
                                const midpoint = target.getBoundingClientRect().top + target.offsetHeight / 2;
                                list.insertBefore(dragging, event.clientY < midpoint ? target : target.nextElementSibling);
                                refresh();
                            }
                            const bounds = list.getBoundingClientRect();
                            if (event.clientY < bounds.top + 30) list.scrollTop -= 12;
                            if (event.clientY > bounds.bottom - 30) list.scrollTop += 12;
                        });
                        const finish = cancelled => {
                            if (!dragging) return;
                            if (cancelled) dragStartOrder.forEach(row => list.appendChild(row));
                            dragging.classList.remove('is-dragging');
                            dragging = null;
                            dragStartOrder = null;
                            refresh();
                        };
                        list.addEventListener('pointerup', () => finish(false));
                        list.addEventListener('pointercancel', () => finish(true));
                        list.addEventListener('lostpointercapture', () => finish(false));
                        reset.addEventListener('click', () => {
                            original.forEach(row => list.appendChild(row));
                            refresh();
                        });
                        form.addEventListener('submit', () => {
                            save.disabled = true;
                            status.textContent = 'Saving sequence…';
                        });
                        refresh();
                    });
                })();
            </script>
        @endpush
    @endonce
@endif
