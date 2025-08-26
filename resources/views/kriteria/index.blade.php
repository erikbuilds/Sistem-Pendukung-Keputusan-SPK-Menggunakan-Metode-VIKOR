<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                    role="alert">
                    <strong class="font-bold">Sukses!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                    role="alert">
                    <strong class="font-bold">Oops!</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Daftar Kriteria</h2>
                <a href="{{ route('kriteria.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg shadow-md transition duration-200">
                    ➕ Tambah Kriteria
                </a>
            </div>

            <!-- Search dan Dropdown -->
            <div class="flex justify-between items-center gap-3 mb-4">
                <!-- Dropdown aksi (pada posisi kiri) -->
                <div id="dropdown-aksi" class="relative hidden">
                    <button class="text-gray-700 bg-gray-200 px-3 py-2 rounded hover:bg-gray-300"
                        id="aksi-dropdown-btn">
                        ⋮
                    </button>
                    <div id="aksi-dropdown-menu"
                        class="absolute mt-2 w-40 bg-white border rounded shadow-lg hidden z-50">
                        <button id="btn-dropdown-delete-selected"
                            class="w-full text-left px-4 py-2 hover:bg-red-100 text-red-700">🗑️ Hapus Terpilih</button>
                    </div>
                </div>

                <!-- Spacer supaya dropdown aksi tetap di kiri, search di kanan -->
                <div class="flex-grow"></div>

                <!-- Search (selalu di kanan) -->
                <input type="text" id="search-kriteria" placeholder="🔍 Cari kriteria..."
                    class="w-64 px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white" />
            </div>



            <form method="POST" action="{{ route('kriteria.delete.selected') }}" id="form-delete-selected">
                @csrf
                @method('DELETE')
                <input type="hidden" name="ids" id="selected-kriteria-ids" />
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse rounded-lg overflow-hidden shadow-md">
                        <thead>
                            <tr class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 uppercase text-sm">
                                <th class="px-4 py-3"><input type="checkbox" id="check-all" /></th>
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-left">Jenis</th>
                                <th class="px-4 py-3 text-left">Bobot</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="kriteria-table" class="text-gray-700 dark:text-gray-300">
                            @forelse ($kriterias as $kriteria)
                                <tr
                                    class="border-t dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                    <td class="px-4 py-3">
                                        <input type="checkbox" name="selected[]" value="{{ $kriteria->id }}"
                                            class="row-checkbox" />
                                    </td>
                                    <td class="px-4 py-3">{{ $kriteria->nama }}</td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="px-3 py-1 rounded-full text-white text-sm font-semibold
                                            {{ $kriteria->jenis == 'benefit' ? 'bg-green-500' : 'bg-red-500' }}">
                                            {{ ucfirst($kriteria->jenis) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-semibold">{{ $kriteria->bobot }}</td>
                                    <td class="px-4 py-3 space-x-2 text-center">
                                        <a href="{{ route('kriteria.edit', $kriteria) }}"
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow-md transition duration-200">
                                            ✏️ Edit
                                        </a>
                                        <button type="button"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow-md transition duration-200 delete-individual-btn"
                                            data-id="{{ $kriteria->id }}" data-name="{{ $kriteria->nama }}">
                                            🗑 Hapus
                                        </button>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-gray-500 dark:text-gray-400">Belum
                                        ada data kriteria.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    <div id="confirmation-modal"
        class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-xl w-96">
            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">Konfirmasi Hapus</h3>
            <p id="modal-message" class="text-gray-700 dark:text-gray-300 mb-6">Apakah Anda yakin ingin menghapus data
                ini?</p>
            <div class="flex justify-end gap-3">
                <button id="cancel-delete-btn"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg">Batal</button>
                <button id="confirm-delete-btn"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">Hapus</button>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
        const checkAll = document.getElementById('check-all');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        const dropdownAksi = document.getElementById('dropdown-aksi');
        const searchInput = document.getElementById('search-kriteria');
        const tableBody = document.getElementById('kriteria-table');

        const dropdownBtn = document.getElementById('aksi-dropdown-btn');
        const dropdownMenu = document.getElementById('aksi-dropdown-menu');
        const btnDeleteSelected = document.getElementById('btn-dropdown-delete-selected'); // Changed ID for clarity
        const formDeleteSelected = document.getElementById('form-delete-selected');
        const inputIds = document.getElementById('selected-kriteria-ids'); // Changed ID for clarity

        // Modal elements
        const confirmationModal = document.getElementById('confirmation-modal');
        const modalMessage = document.getElementById('modal-message');
        const cancelDeleteBtn = document.getElementById('cancel-delete-btn');
        const confirmDeleteBtn = document.getElementById('confirm-delete-btn');

        let currentFormToSubmit = null; // To store the form that needs to be submitted after confirmation

        // Event listener for individual delete buttons
        document.querySelectorAll('.delete-individual-btn').forEach(button => {
            button.addEventListener('click', function() {
                const kriteriaId = this.dataset.id;
                const kriteriaName = this.dataset.name;
                modalMessage.textContent = `Apakah Anda yakin ingin menghapus kriteria "${kriteriaName}"?`;
                confirmationModal.classList.remove('hidden');

                // Create a temporary form for individual deletion
                const tempForm = document.createElement('form');
                tempForm.setAttribute('action', `/kriteria/${kriteriaId}`); // Adjust this route if needed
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
                alert('Pilih minimal satu data untuk dihapus.');
                return;
            }
            modalMessage.textContent =
                `Apakah Anda yakin ingin menghapus ${selected.length} data kriteria yang dipilih?`;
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
                const nama = row.querySelector('td:nth-child(2)')?.innerText.toLowerCase() || '';
                row.style.display = nama.includes(keyword) ? '' : 'none';
            });
        });

        toggleDropdown(); // init state
    </script>
</x-app-layout>
