<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tracken</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        body { background-color: #fafafa; color: #1a1a1a; }
        .btn-black { background: #000; color: #fff; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 500; transition: opacity 0.2s; }
        .btn-black:hover { opacity: 0.8; }
        .input-minimal { border: 1px solid #e5e5e5; border-radius: 6px; padding: 0.5rem; width: 100%; outline: none; transition: border-color 0.2s; }
        .input-minimal:focus { border-color: #000; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 0.75rem; text-transform: uppercase; tracking: 0.05em; color: #6b7280; padding: 1rem 0.5rem; border-bottom: 1px solid #e5e5e5; }
        td { padding: 1rem 0.5rem; border-bottom: 1px solid #f3f4f6; font-size: 0.875rem; }
        .pagination-btn { padding: 0.4rem 0.8rem; border: 1px solid #e5e5e5; border-radius: 4px; transition: all 0.2s; }
        .pagination-btn:hover:not(:disabled) { border-color: #000; background: #fafafa; }
        .pagination-btn.active { background: #000; color: #fff; border-color: #000; }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="max-w-6xl mx-auto py-16 px-6">
        <header class="mb-12">
            <h1 class="text-2xl font-semibold tracking-tight">Tracken</h1>
        </header>

        <!-- Create Section -->
        <section class="mb-12">
            <form id="create-link-form" class="flex gap-3">
                <input type="url" name="url_full" id="url_full" required
                       class="input-minimal"
                       placeholder="Inserir URL...">
                <button type="submit" class="btn-black shrink-0">Encurtador</button>
            </form>
        </section>

        <!-- Search Section -->
        <section class="mb-6">
            <input type="text" id="search-input" class="input-minimal" placeholder="Buscar por URL">
        </section>

        <!-- Table Section -->
        <section class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th class="pl-6">URL</th>
                            <th>Hash</th>
                            <th>Ativo?</th>
                            <th class="pr-6 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="links-table-body">
                        <!-- Content loaded via jQuery -->
                    </tbody>
                </table>
            </div>

            <!-- Pagination Section -->
            <div id="pagination-container" class="px-6 py-4 flex items-center justify-between border-t border-gray-100 bg-gray-50/50">
                <!-- Pagination info and buttons -->
            </div>
        </section>

        <!-- Edit Modal -->
        <div id="edit-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
                <!-- Backdrop overlay -->
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeEditModal()"></div>

                <!-- Modal panel -->
                <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md p-8">
                    <h3 class="text-lg font-semibold mb-6">Edit Link</h3>
                    <form id="edit-link-form" class="space-y-6">
                        <input type="hidden" name="id" id="edit-id">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-gray-500 font-bold mb-2">Full URL</label>
                            <input type="url" name="url_full" id="edit-url_full" required class="input-minimal">
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="active" id="edit-active" class="w-4 h-4 rounded border-gray-300">
                            <label for="edit-active" class="text-sm text-gray-700">Ativo</label>
                        </div>
                        <div class="flex justify-end gap-3 pt-4">
                            <button type="button" onclick="closeEditModal()" class="text-sm font-medium text-gray-500 hover:text-black">Cancel</button>
                            <button type="submit" class="btn-black">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div id="delete-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
                <!-- Backdrop overlay -->
                <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeDeleteModal()"></div>

                <!-- Modal panel -->
                <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-sm p-8 text-center">
                    <h3 class="text-lg font-semibold mb-2">Delete Link?</h3>
                    <p class="text-gray-500 text-sm mb-8">This action cannot be undone.</p>
                    <input type="hidden" id="delete-id">
                    <div class="flex flex-col gap-2">
                        <button type="button" onclick="confirmDelete()" class="btn-black bg-red-600 hover:bg-red-700">Delete</button>
                        <button type="button" onclick="closeDeleteModal()" class="text-sm font-medium text-gray-500 hover:text-black py-2">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            loadLinks();

            $('#create-link-form').on('submit', function(e) {
                e.preventDefault();
                $.post('/api/links', { url_full: $('#url_full').val(), active: 1 }, function() {
                    $('#url_full').val('');
                    loadLinks();
                }).fail(function(xhr) { alert(xhr.responseJSON.message); });
            });

            $('#edit-link-form').on('submit', function(e) {
                e.preventDefault();
                const id = $('#edit-id').val();
                $.ajax({
                    url: '/api/links/' + id,
                    method: 'PUT',
                    data: { url_full: $('#edit-url_full').val(), active: $('#edit-active').is(':checked') ? 1 : 0 },
                    success: function() { closeEditModal(); loadLinks(); }
                });
            });

            // Debounced search
            let searchTimeout;
            $('#search-input').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    loadLinks(1);
                }, 300);
            });
        });

        function loadLinks(page = 1) {
            const search = $('#search-input').val();
            $.get('/api/links', { page: page, search: search }, function(res) {
                renderLinks(res.data);
                renderPagination(res);
            });
        }

        function renderLinks(links) {
            const $body = $('#links-table-body').empty();
            links.forEach(link => {
                $body.append(`
                    <tr>
                        <td class="pl-6 max-w-xs truncate text-gray-900 font-medium" title="${link.url_full}">${link.url_full}</td>
                        <td class="font-mono text-gray-500 text-xs">${link.url_short}</td>
                        <td>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full ${link.active ? 'bg-green-500' : 'bg-red-500'}"></span>
                                <span class="text-xs text-gray-500">${link.active ? 'Ativo' : 'Inativo'}</span>
                            </span>
                        </td>
                        <td class="pr-6 text-right">
                            <a href="${link.url_short}" target="_blank" class="text-xs font-semibold text-green-400 hover:text-green-100 transition-colors mr-3">Testar link</a>
                            <button onclick="openEditModal(${link.id})" class="text-xs font-semibold text-gray-400 hover:text-black transition-colors mr-3">Editar</button>
                            <button onclick="openDeleteModal(${link.id})" class="text-xs font-semibold text-red-400 hover:text-red-600 transition-colors">Remover</button>
                        </td>
                    </tr>
                `);
            });
        }

        function renderPagination(res) {
            const $container = $('#pagination-container').empty();
            if (res.last_page <= 1) return;

            let html = `
                <div class="text-xs text-gray-500">
                    Mostrando <span class="font-semibold text-gray-900">${res.from}</span> para <span class="font-semibold text-gray-900">${res.to}</span> de <span class="font-semibold text-gray-900">${res.total}</span>
                </div>
                <div class="flex gap-1">
                    <button onclick="loadLinks(${res.current_page - 1})" ${res.current_page === 1 ? 'disabled' : ''} class="pagination-btn text-xs disabled:opacity-30 disabled:cursor-not-allowed">PREV</button>
            `;

            for (let i = 1; i <= res.last_page; i++) {
                html += `<button onclick="loadLinks(${i})" class="pagination-btn text-xs ${i === res.current_page ? 'active' : ''}">${i}</button>`;
            }

            html += `
                    <button onclick="loadLinks(${res.current_page + 1})" ${res.current_page === res.last_page ? 'disabled' : ''} class="pagination-btn text-xs disabled:opacity-30 disabled:cursor-not-allowed">NEXT</button>
                </div>
            `;
            $container.append(html);
        }

        function openEditModal(id) {
            $.get('/api/links/' + id, function(link) {
                $('#edit-id').val(link.id);
                $('#edit-url_full').val(link.url_full);
                $('#edit-active').prop('checked', !!link.active);
                $('#edit-modal').removeClass('hidden');
            });
        }
        function closeEditModal() { $('#edit-modal').addClass('hidden'); }
        function openDeleteModal(id) { $('#delete-id').val(id); $('#delete-modal').removeClass('hidden'); }
        function closeDeleteModal() { $('#delete-modal').addClass('hidden'); }
        function confirmDelete() {
            const id = $('#delete-id').val();
            $.ajax({ url: '/api/links/' + id, method: 'DELETE', success: function() { closeDeleteModal(); loadLinks(); } });
        }
    </script>
</body>
</html>
