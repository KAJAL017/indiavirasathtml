@extends('admin.layouts.app')

@section('title', 'Header Navigations')

@section('extra_css')
<style>
    #navModal { background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); }
    #navModalContent { box-shadow: -20px 0 50px rgba(0, 0, 0, 0.1); }
</style>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Header Navigations</h1>
            <p class="text-sm text-gray-600 mt-1">Manage the main header navigation menu items for your storefront.</p>
        </div>
        <button onclick="openAddModal()" class="px-5 py-2.5 bg-[#0082C3] text-white text-sm font-semibold rounded-lg hover:bg-[#006ba3] transition-all">
            <i class="fas fa-plus mr-2"></i> Add New Nav
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 uppercase text-[11px] font-bold">
                <tr>
                    <th class="px-6 py-4 w-20 text-center">Order</th>
                    <th class="px-6 py-4">Title / Type</th>
                    <th class="px-6 py-4">Badge / URL</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($items as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-600">
                            {{ $item->sort_order }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">{{ $item->title }}</div>
                        <div class="text-[10px] uppercase font-bold text-gray-400 mt-0.5 tracking-wider">{{ $item->type }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($item->badge_text)
                            <span class="text-xs bg-[#00AEEF] text-white px-2 py-0.5 rounded font-medium">{{ $item->badge_text }}</span>
                        @endif
                        <div class="text-xs text-blue-500 truncate max-w-[200px] mt-1">{{ $item->url }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" {{ $item->status ? 'checked' : '' }} onchange="toggleStatus({{ $item->id }})">
                            <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#0082C3]"></div>
                        </label>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="editNav({{ $item->id }})" class="p-2 text-gray-400 hover:text-[#0082C3]"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteNav({{ $item->id }})" class="p-2 text-gray-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">No navigation items found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Global Toast --}}
<div id="toast" class="hidden fixed top-5 right-5 z-[9999] px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium transition-all"></div>

{{-- MODAL --}}
<div id="navModal" class="hidden fixed inset-0 z-50 overflow-y-auto" onclick="closeModalOnBackdrop(event)">
    <div id="navModalContent" class="fixed right-0 top-0 h-full w-full max-w-xl bg-white shadow-2xl flex flex-col translate-x-full transition-transform duration-500" onclick="event.stopPropagation()">

        <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-900">Add Navigation</h3>
            <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-8">
            <form id="navForm" class="space-y-6">
                <input type="hidden" name="id" id="navId">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Title</label>
                        <input type="text" name="title" id="inpTitle" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Badge Text</label>
                        <input type="text" name="badge_text" id="inpBadge" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm" placeholder="e.g. NEW">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Type</label>
                        <select name="type" id="inpType" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm">
                            <option value="category">Category</option>
                            <option value="collection">Collection</option>
                            <option value="brand">Brand</option>
                            <option value="custom_url">Custom URL</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Sort Order</label>
                        <input type="number" name="sort_order" id="inpSort" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm" value="0">
                    </div>
                </div>

                {{-- URL Field --}}
                <div id="customUrlField">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2" id="urlLabel">Slug / URL</label>
                    <input type="text" name="custom_url" id="inpCustomUrl" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm" placeholder="e.g. men-shoes or https://google.com">
                    <p class="text-[10px] text-gray-400 mt-1 italic">For Categories/Brands/Collections, enter the slug. For others, enter full URL.</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Image URL</label>
                        <input type="text" name="image_url" id="inpImageUrl" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Mobile Image URL</label>
                        <input type="text" name="mobile_image_url" id="inpMobileImage" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm">
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="open_in_new_tab" id="inpNewTab" class="w-4 h-4 rounded border-gray-300 text-[#0082C3]" value="1">
                    <label for="inpNewTab" class="text-sm font-medium text-gray-700">Open in new tab</label>
                </div>
            </form>
        </div>

        <div class="p-8 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
            <button onclick="closeModal()" class="px-6 py-2.5 text-sm font-bold text-gray-500 uppercase tracking-widest">Cancel</button>
            <button type="submit" form="navForm" class="px-10 py-2.5 bg-[#0082C3] hover:bg-[#006ba3] text-white rounded-lg font-bold shadow-sm uppercase tracking-widest text-xs">Save Nav</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const API_URL = "{{ route('admin.header-navigations.index') }}";
    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

    function openAddModal() {
        resetForm();
        document.getElementById('modalTitle').textContent = 'Add Navigation';
        showModal();
    }

    function showModal() {
        const modal = document.getElementById('navModal');
        const content = document.getElementById('navModalContent');
        modal.classList.remove('hidden');
        content.offsetHeight;
        content.style.transform = 'translateX(0)';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('navModal');
        const content = document.getElementById('navModalContent');
        content.style.transform = 'translateX(100%)';
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 500);
    }

    function closeModalOnBackdrop(event) {
        if (event.target.id === 'navModal') closeModal();
    }

    function resetForm() {
        $('#navForm')[0].reset();
        $('#navId').val('');
    }

    function editNav(id) {
        resetForm();
        $.get(`${API_URL}/${id}`, function(res) {
            if(res.success) {
                const n = res.data;
                $('#navId').val(n.id);
                $('#inpTitle').val(n.title);
                $('#inpBadge').val(n.badge_text);
                $('#inpType').val(n.type);
                $('#inpSort').val(n.sort_order);
                $('#inpCustomUrl').val(n.custom_url);
                $('#inpImageUrl').val(n.image_url);
                $('#inpMobileImage').val(n.mobile_image_url);
                $('#inpNewTab').prop('checked', n.open_in_new_tab);
                document.getElementById('modalTitle').textContent = 'Update Navigation';
                showModal();
            }
        });
    }

    $('#navForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#navId').val();
        const url = id ? `${API_URL}/${id}` : API_URL;
        const method = id ? 'PUT' : 'POST';
        let data = $(this).serialize();

        $.ajax({
            url: url, method: method, data: data,
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
            success: function(res) { if(res.success) location.reload(); },
            error: function(err) { 
                const errors = err.responseJSON.errors;
                let msg = 'Save failed';
                if(errors) msg = Object.values(errors)[0][0];
                toast(msg, 'error'); 
            }
        });
    });

    function toggleStatus(id) {
        $.post(`${API_URL}/${id}/toggle-status`, { _token: CSRF_TOKEN }, function(res) {
            if(res.success) toast('Status updated');
        });
    }

    function deleteNav(id) {
        if(confirm('Are you sure you want to delete this navigation item?')) {
            $.ajax({
                url: `${API_URL}/${id}`, method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                success: function() { location.reload(); }
            });
        }
    }

    function toast(msg, type = 'success') {
        const el = document.getElementById('toast');
        el.textContent = msg;
        el.className = `fixed top-5 right-5 z-[9999] px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium ${
            type === 'success' ? 'bg-green-600' : type === 'error' ? 'bg-red-600' : 'bg-blue-600'
        }`;
        el.classList.remove('hidden');
        setTimeout(() => el.classList.add('hidden'), 3000);
    }
</script>
@endpush
