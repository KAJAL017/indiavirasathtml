@extends('admin.layouts.app')

@section('title', 'Manage Links - ' . $menu->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.menus.index') }}" class="w-10 h-10 flex items-center justify-center bg-white border border-gray-200 rounded-xl text-gray-400 hover:text-gray-900 transition-all shadow-sm"><i class="fas fa-arrow-left"></i></a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $menu->name }}</h1>
                <p class="text-sm text-gray-600 mt-1">Add, remove and reorder links for this menu.</p>
            </div>
        </div>
        <button onclick="openAddItemModal()" class="px-5 py-2.5 bg-[#0082C3] text-white text-sm font-semibold rounded-lg hover:bg-[#006ba3] transition-all shadow-sm">
            <i class="fas fa-plus mr-2"></i> Add New Link
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Navigation Links</span>
            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Drag to reorder</span>
        </div>
        <div id="menuItemsList" class="divide-y divide-gray-100">
            @forelse($menu->items as $item)
                <div class="menu-item-row group p-4 hover:bg-gray-50 flex items-center justify-between" data-id="{{ $item->id }}">
                    <div class="flex items-center gap-4">
                        <div class="cursor-move text-gray-300 group-hover:text-gray-400"><i class="fas fa-grip-vertical"></i></div>
                        <div>
                            <div class="font-bold text-gray-900 text-sm">{{ $item->title }}</div>
                            <div class="text-xs text-blue-500 font-mono">{{ $item->url }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button onclick="editItem({{ json_encode($item) }})" class="p-2 text-gray-400 hover:text-[#0082C3]"><i class="fas fa-edit text-xs"></i></button>
                        <button onclick="deleteItem({{ $item->id }})" class="p-2 text-gray-400 hover:text-red-600"><i class="fas fa-trash text-xs"></i></button>
                    </div>
                </div>
                {{-- Children --}}
                @foreach($item->children as $child)
                <div class="menu-item-row group p-4 pl-12 hover:bg-gray-50 flex items-center justify-between border-l-4 border-gray-100" data-id="{{ $child->id }}">
                    <div class="flex items-center gap-4">
                        <div class="cursor-move text-gray-300 group-hover:text-gray-400"><i class="fas fa-grip-vertical"></i></div>
                        <div>
                            <div class="font-bold text-gray-600 text-sm">{{ $child->title }}</div>
                            <div class="text-[10px] text-blue-400 font-mono">{{ $child->url }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button onclick="editItem({{ json_encode($child) }})" class="p-2 text-gray-400 hover:text-[#0082C3]"><i class="fas fa-edit text-xs"></i></button>
                        <button onclick="deleteItem({{ $child->id }})" class="p-2 text-gray-400 hover:text-red-600"><i class="fas fa-trash text-xs"></i></button>
                    </div>
                </div>
                @endforeach
            @empty
                <div class="p-12 text-center text-gray-400 italic">No links added yet.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- MODAL --}}
<div id="itemModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 id="itemModalTitle" class="text-lg font-bold text-gray-900">Add Link</h3>
            <button onclick="closeItemModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
        </div>
        <form id="itemForm" class="p-6 space-y-4">
            <input type="hidden" name="id" id="itemId">
            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
            
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Title</label>
                <input type="text" name="title" id="itemTitle" class="w-full px-4 py-2 rounded-lg border border-gray-200 outline-none text-sm" placeholder="e.g. About Us" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">URL / Path</label>
                <input type="text" name="url" id="itemUrl" class="w-full px-4 py-2 rounded-lg border border-gray-200 outline-none text-sm font-mono" placeholder="e.g. /about or https://..." required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Parent</label>
                    <select name="parent_id" id="itemParent" class="w-full px-4 py-2 rounded-lg border border-gray-200 outline-none text-sm">
                        <option value="">None (Top Level)</option>
                        @foreach($menu->items as $i) <option value="{{ $i->id }}">{{ $i->title }}</option> @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Target</label>
                    <select name="target" id="itemTarget" class="w-full px-4 py-2 rounded-lg border border-gray-200 outline-none text-sm">
                        <option value="_self">Same Tab</option>
                        <option value="_blank">New Tab</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="button" onclick="closeItemModal()" class="flex-1 px-4 py-2 text-sm font-bold text-gray-500 bg-gray-50 rounded-lg hover:bg-gray-100 uppercase tracking-widest">Cancel</button>
                <button type="submit" class="flex-1 px-4 py-2 text-sm font-bold text-white bg-[#0082C3] rounded-lg hover:bg-[#006ba3] uppercase tracking-widest">Save Link</button>
            </div>
        </form>
    </div>
</div>

{{-- Global Toast --}}
<div id="toast" class="hidden fixed top-5 right-5 z-[9999] px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium transition-all"></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    const API_URL = "{{ route('admin.menu-items.store') }}";
    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

    function openAddItemModal() {
        $('#itemForm')[0].reset();
        $('#itemId').val('');
        $('#itemModalTitle').text('Add Link');
        $('#itemModal').removeClass('hidden');
    }

    function editItem(item) {
        $('#itemId').val(item.id);
        $('#itemTitle').val(item.title);
        $('#itemUrl').val(item.url);
        $('#itemParent').val(item.parent_id || '');
        $('#itemTarget').val(item.target);
        $('#itemModalTitle').text('Edit Link');
        $('#itemModal').removeClass('hidden');
    }

    function closeItemModal() {
        $('#itemModal').addClass('hidden');
    }

    $('#itemForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#itemId').val();
        const url = id ? `/admin/menu-items/${id}` : API_URL;
        const method = id ? 'PUT' : 'POST';
        
        $.ajax({
            url: url, method: method,
            data: $(this).serialize(),
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
            success: function(res) { if(res.success) location.reload(); },
            error: function(err) { toast('Error saving item', 'error'); }
        });
    });

    function deleteItem(id) {
        if(confirm('Are you sure?')) {
            $.ajax({
                url: `/admin/menu-items/${id}`, method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                success: function() { location.reload(); }
            });
        }
    }

    // Sortable Integration
    const el = document.getElementById('menuItemsList');
    if (el) {
        new Sortable(el, {
            animation: 150,
            ghostClass: 'bg-blue-50',
            handle: '.cursor-move',
            onEnd: function() {
                const items = [];
                $('#menuItemsList > .menu-item-row').each(function(index) {
                    items.push({ id: $(this).data('id'), sort_order: index * 10 });
                });
                $.post("{{ route('admin.menu-items.reorder') }}", { _token: CSRF_TOKEN, items: items });
            }
        });
    }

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
