@extends('admin.layouts.app')

@section('title', 'Navigation Menus')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Navigation Menus</h1>
            <p class="text-sm text-gray-600 mt-1">Manage header and footer navigation links.</p>
        </div>
        {{-- For safety, we keep locations fixed for now, but allow creating more --}}
        <button onclick="openAddModal()" class="px-5 py-2.5 bg-[#0082C3] text-white text-sm font-semibold rounded-lg hover:bg-[#006ba3] transition-all">
            <i class="fas fa-plus mr-2"></i> Create New Menu
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($menus as $menu)
        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-[#0082C3] text-xl">
                    <i class="fas fa-list-ul"></i>
                </div>
                <div class="flex gap-2">
                    <button onclick="editMenu({{ $menu->id }}, '{{ $menu->name }}', '{{ $menu->location }}')" class="text-gray-400 hover:text-[#0082C3]"><i class="fas fa-cog"></i></button>
                </div>
            </div>
            <h3 class="text-lg font-bold text-gray-900">{{ $menu->name }}</h3>
            <p class="text-xs font-mono text-gray-400 mt-1 uppercase tracking-widest">Location: {{ $menu->location }}</p>
            
            <div class="mt-6 flex items-center justify-between border-t border-gray-50 pt-4">
                <span class="text-sm font-medium text-gray-500">{{ $menu->all_items_count }} Items</span>
                <a href="{{ route('admin.menus.show', $menu->id) }}" class="text-sm font-bold text-[#0082C3] hover:underline flex items-center gap-1">
                    Manage Links <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Global Toast --}}
<div id="toast" class="hidden fixed top-5 right-5 z-[9999] px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium transition-all"></div>

{{-- MODAL --}}
<div id="menuModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 id="modalTitle" class="text-lg font-bold text-gray-900">Add Menu</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
        </div>
        <form id="menuForm" class="p-6 space-y-4">
            <input type="hidden" name="id" id="menuId">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Menu Name</label>
                <input type="text" name="name" id="inpName" class="w-full px-4 py-2 rounded-lg border border-gray-200 outline-none text-sm" placeholder="e.g. Footer Info" required>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Location Key</label>
                <input type="text" name="location" id="inpLocation" class="w-full px-4 py-2 rounded-lg border border-gray-200 outline-none text-sm font-mono" placeholder="e.g. footer_info" required>
                <p class="text-[10px] text-gray-400 mt-1 italic">Unique key used in template code.</p>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2 text-sm font-bold text-gray-500 bg-gray-50 rounded-lg hover:bg-gray-100 uppercase tracking-widest">Cancel</button>
                <button type="submit" class="flex-1 px-4 py-2 text-sm font-bold text-white bg-[#0082C3] rounded-lg hover:bg-[#006ba3] uppercase tracking-widest">Save Menu</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const API_URL = "{{ route('admin.menus.index') }}";
    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

    function openAddModal() {
        $('#menuForm')[0].reset();
        $('#menuId').val('');
        $('#modalTitle').text('Add Menu');
        $('#menuModal').removeClass('hidden');
    }

    function editMenu(id, name, location) {
        $('#menuId').val(id);
        $('#inpName').val(name);
        $('#inpLocation').val(location);
        $('#modalTitle').text('Edit Menu Settings');
        $('#menuModal').removeClass('hidden');
    }

    function closeModal() {
        $('#menuModal').addClass('hidden');
    }

    $('#menuForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#menuId').val();
        const url = id ? `${API_URL}/${id}` : API_URL;
        const method = id ? 'PUT' : 'POST';
        
        $.ajax({
            url: url, method: method,
            data: $(this).serialize(),
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
            success: function(res) { if(res.success) location.reload(); },
            error: function(err) { toast(err.responseJSON.message || 'Error saving menu', 'error'); }
        });
    });

    function toast(msg, type = 'success') {
        const el = document.getElementById('toast');
        el.textContent = msg;
        el.className = `fixed top-5 right-5 z-[9999] px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium ${
            type === 'success' ? 'bg-green-600' : 'bg-red-600'
        }`;
        el.classList.remove('hidden');
        setTimeout(() => el.classList.add('hidden'), 3000);
    }
</script>
@endpush
