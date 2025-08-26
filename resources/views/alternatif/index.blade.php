<x-app-layout>
    <div class="max-w-7xl mx-auto p-4 sm:p-6">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-4 sm:p-6 space-y-6">

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                    role="alert">
                    <strong class="font-bold">Sukses!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Oops!</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Upload -->
            <form action="{{ route('alternatif.upload') }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="file" name="file"
                    class="w-full sm:w-auto border rounded-lg px-3 py-2 dark:bg-gray-700 dark:text-white" />
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-md transition w-full sm:w-auto">
                    📤 Upload
                </button>
            </form>

            <!-- Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-gray-200">📄 Daftar Alternatif</h2>
                <a href="{{ route('alternatif.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition w-full sm:w-auto text-center">
                    ➕ Tambah Alternatif
                </a>
            </div>
            <!-- Dropdown + Search -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                <!-- Wrapper dropdown + spacer -->
                <div class="flex w-full sm:w-auto sm:flex-shrink-0">
                    <div id="dropdown-aksi" class="relative w-full sm:w-auto">
                        <button id="aksi-dropdown-btn"
                            class="w-full sm:w-auto text-gray-700 bg-gray-200 px-3 py-2 rounded hover:bg-gray-300">⋮</button>
                        <div id="aksi-dropdown-menu"
                            class="absolute mt-2 w-40 bg-white border rounded shadow-lg hidden z-50">
                            <button id="btn-dropdown-delete"
                                class="w-full text-left px-4 py-2 hover:bg-red-100 text-red-700">🗑️ Hapus
                                Terpilih</button>
                        </div>
                    </div>
                    <div class="hidden sm:block flex-grow"></div> <!-- Spacer supaya search di kanan -->
                </div>

                <input type="text" id="search-alternatif" placeholder="🔍 Cari nama..."
                    class="w-full sm:w-64 px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
            </div>


            <!-- Table -->
            <form id="form-delete-selected" method="POST" action="{{ route('alternatif.destroySelected') }}">
                @csrf @method('DELETE')
                <input type="hidden" name="ids" id="selected-ids" />

                <div class="overflow-x-auto shadow rounded-lg">
                    <table class="w-full border-collapse text-xs sm:text-sm">
                        <thead
                            class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-[11px] sm:text-sm uppercase">
                            <tr>
                                <th class="px-4 py-3 text-center"><input type="checkbox" id="check-all"></th>
                                <th class="px-4 py-3 text-left">No</th>
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="alternatif-table">
                            @forelse ($alternatifs as $index => $alternatif)
                                <tr
                                    class="border-t dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" class="row-checkbox" value="{{ $alternatif->id }}">
                                    </td>
                                    <td class="px-4 py-3">{{ $alternatifs->firstItem() + $index }}</td>
                                    <td class="px-4 py-3">{{ $alternatif->nama }}</td>
                                    <td class="px-4 py-3 flex justify-center gap-2 flex-wrap">
                                        <a href="{{ route('alternatif.edit', $alternatif) }}"
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg shadow text-xs sm:text-sm">
                                            ✏️ Edit
                                        </a>
                                        <button type="button"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow-md transition delete-individual-btn text-xs sm:text-sm"
                                            data-id="{{ $alternatif->id }}" data-name="{{ $alternatif->nama }}">
                                            🗑 Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4"
                                        class="text-center py-4 text-gray-500 dark:text-gray-400 text-sm sm:text-base">
                                        Belum ada data alternatif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $alternatifs->links() }}
            </div>
        </div>
    </div>
    <!-- Custom Confirmation Modal -->
    <div id="confirmation-modal"
        class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-xl w-full max-w-xs sm:max-w-md">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Konfirmasi Hapus</h3>
            <p id="modal-message" class="text-gray-700 dark:text-gray-300 mb-6 text-sm sm:text-base">
                Apakah Anda yakin ingin menghapus data ini?</p>
            <div class="flex flex-col sm:flex-row justify-end gap-3">
                <button id="cancel-delete-btn"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg w-full sm:w-auto">
                    Batal
                </button>
                <button id="confirm-delete-btn"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg w-full sm:w-auto">
                    Hapus
                </button>
            </div>
        </div>
    </div>





    <!-- Script -->
    <script>
        const checkAll = document.getElementById('check-all');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        const dropdownAksi = document.getElementById('dropdown-aksi');
        const dropdownBtn = document.getElementById('aksi-dropdown-btn');
        const dropdownMenu = document.getElementById('aksi-dropdown-menu');
        const btnDeleteSelected = document.getElementById('btn-dropdown-delete');
        const formDeleteSelected = document.getElementById('form-delete-selected'); // Renamed for clarity
        const inputIds = document.getElementById('selected-ids');
        const searchInput = document.getElementById('search-alternatif');
        const tableBody = document.getElementById('alternatif-table');

        // Modal elements
        const confirmationModal = document.getElementById('confirmation-modal');
        const modalMessage = document.getElementById('modal-message');
        const cancelDeleteBtn = document.getElementById('cancel-delete-btn');
        const confirmDeleteBtn = document.getElementById('confirm-delete-btn');

        let currentFormToSubmit = null; // To store the form that needs to be submitted after confirmation

        // Event listener for individual delete buttons
        document.querySelectorAll('.delete-individual-btn').forEach(button => {
            button.addEventListener('click', function() {
                const alternatifId = this.dataset.id;
                const alternatifName = this.dataset.name;
                modalMessage.textContent =
                    `Apakah Anda yakin ingin menghapus alternatif "${alternatifName}"?`;
                confirmationModal.classList.remove('hidden');

                // Create a temporary form for individual deletion
                const tempForm = document.createElement('form');
                tempForm.setAttribute('action',
                    `/alternatif/${alternatifId}`); // Adjust this route if needed
                tempForm.setAttribute('method', 'POST');
                tempForm.style.display = 'none'; // Hide the form

                // Add CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.setAttribute('type', 'hidden');
                csrfInput.setAttribute('name', '_token');
                csrfInput.setAttribute('value', '{{ csrf_token() }}');
                tempForm.appendChild(csrfInput);

                // Add DELETE method spoofing
                const methodInput = document.createElement('input');
                methodInput.setAttribute('type', 'hidden');
                methodInput.setAttribute('name', '_method');
                methodInput.setAttribute('value', 'DELETE');
                tempForm.appendChild(methodInput);

                document.body.appendChild(tempForm);
                currentFormToSubmit = tempForm;
            });
        });

        // Event listener for "Hapus Terpilih" button in dropdown
        btnDeleteSelected.addEventListener('click', () => {
            const selected = Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);
            if (selected.length === 0) {
                // Using a simple alert for this specific case, as it's less critical than a delete confirmation.
                // For a production app, you might want to replace this with a small toast notification.
                alert('Pilih minimal satu data untuk dihapus.');
                return;
            }
            modalMessage.textContent =
                `Apakah Anda yakin ingin menghapus ${selected.length} data alternatif yang dipilih?`;
            confirmationModal.classList.remove('hidden');
            inputIds.value = selected.join(','); // Set the hidden input for selected IDs
            currentFormToSubmit = formDeleteSelected; // Set the form for batch deletion
        });

        // Modal button event listeners
        cancelDeleteBtn.addEventListener('click', () => {
            confirmationModal.classList.add('hidden');
            if (currentFormToSubmit && currentFormToSubmit !== formDeleteSelected) {
                // If it was an individual delete form, remove it from the DOM
                currentFormToSubmit.remove();
            }
            currentFormToSubmit = null;
        });

        confirmDeleteBtn.addEventListener('click', () => {
            confirmationModal.classList.add('hidden');
            if (currentFormToSubmit) {
                currentFormToSubmit.submit();
            }
        });


        // Original checkbox and dropdown logic
        checkAll.addEventListener('change', () => {
            checkboxes.forEach(cb => cb.checked = checkAll.checked);
            toggleDropdown();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', toggleDropdown);
        });

        function toggleDropdown() {
            const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
            dropdownAksi.classList.toggle('hidden', !anyChecked);
        }

        dropdownBtn.addEventListener('click', e => {
            e.stopPropagation();
            dropdownMenu.classList.toggle('hidden');
        });

        window.addEventListener('click', e => {
            if (!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
            }
        });

        // Search logic
        searchInput.addEventListener('input', function() {
            const keyword = this.value.toLowerCase();
            tableBody.querySelectorAll('tr').forEach(row => {
                const nama = row.querySelector('td:nth-child(3)')?.innerText.toLowerCase() || '';
                row.style.display = nama.includes(keyword) ? '' : 'none';
            });
        });

        toggleDropdown(); // init state
    </script>
</x-app-layout>
