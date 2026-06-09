@extends('admin.layouts.app')

@section('title', 'Circular Navigation')

@section('extra_css')
<style>
    /* Standard Admin Modal Pattern (Slide from Right) */
    #navItemModal {
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(4px);
    }
    #navItemModalContent {
        box-shadow: -20px 0 50px rgba(0, 0, 0, 0.1);
    }
    .nav-upload-preview { 
        width: 100px; 
        height: 100px; 
        border-radius: 50%; 
        border: 2px dashed #cbd5e1; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        overflow: hidden; 
        background: #f8fafc;
    }
    .nav-upload-preview img { width: 100%; height: 100%; object-fit: cover; }
</style>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Circular Navigation</h1>
            <p class="text-sm text-gray-600 mt-1">Manage circular navigation items for the homepage.</p>
        </div>
        <button onclick="openAddModal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0082C3] text-white text-sm font-semibold rounded-lg hover:bg-[#006ba3] transition-all shadow-sm">
            <i class="fas fa-plus text-xs"></i>
            Add New Item
        </button>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @foreach([
            ['Total Items', $items->count(), 'fa-layer-group', 'blue'],
            ['Active', $items->where('status', true)->count(), 'fa-check-circle', 'green'],
            ['Dynamic', $items->whereIn('type', ['category', 'collection', 'brand'])->count(), 'fa-sync', 'indigo'],
            ['Custom Links', $items->where('type', 'custom_url')->count(), 'fa-link', 'purple']
        ] as [$label, $val, $icon, $color])
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $label }}</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $val }}</p>
                </div>
                <div class="w-12 h-12 bg-{{$color}}-50 rounded-2xl flex items-center justify-center text-{{$color}}-600 text-lg">
                    <i class="fas {{$icon}}"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 uppercase text-[11px] font-bold tracking-wider">
                <tr>
                    <th class="px-6 py-4 text-center w-20">Sort</th>
                    <th class="px-6 py-4">Visual</th>
                    <th class="px-6 py-4">Title</th>
                    <th class="px-6 py-4">Type</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($items as $item)
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-600">
                            {{ $item->sort_order }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <img src="{{ $item->final_image_url ?: 'https://ui-avatars.com/api/?name=?' }}" class="w-10 h-10 rounded-full object-cover border border-gray-100 shadow-sm">
                    </td>
                    <td class="px-6 py-4 font-bold text-gray-900">{{ $item->title }}</td>
                    <td class="px-6 py-4 text-xs text-gray-500 uppercase">{{ str_replace('_', ' ', $item->type) }}</td>
                    <td class="px-6 py-4">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" {{ $item->status ? 'checked' : '' }} onchange="toggleStatus({{ $item->id }})">
                            <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#0082C3]"></div>
                        </label>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="editItem({{ $item->id }})" class="p-2 text-gray-400 hover:text-[#0082C3] transition-colors"><i class="fas fa-edit text-xs"></i></button>
                            <button onclick="deleteItem({{ $item->id }})" class="p-2 text-gray-400 hover:text-red-600 transition-colors"><i class="fas fa-trash text-xs"></i></button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500 italic">No items found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- SIMPLE CRUD MODAL --}}
<div id="navItemModal" class="hidden fixed inset-0 z-50 overflow-y-auto" onclick="closeModalOnBackdrop(event)">
    <div id="navItemModalContent" class="fixed right-0 top-0 h-full w-full max-w-xl bg-white shadow-2xl flex flex-col translate-x-full transition-transform duration-500" onclick="event.stopPropagation()">
        
        {{-- Modal Header --}}
        <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-900">Add Navigation Item</h3>
            <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="flex-1 overflow-y-auto p-8">
            <form id="builderForm" class="space-y-6">
                <input type="hidden" name="id" id="itemId">

                {{-- Visual --}}
                <div class="flex flex-col items-center pb-6 border-b border-gray-50">
                    <div class="nav-upload-preview mb-4" id="upPreviewDesktop"></div>
                    <button type="button" onclick="triggerUpload('image_url')" class="px-4 py-2 border border-gray-200 text-xs font-bold rounded-lg text-gray-700 hover:bg-gray-50 transition-all uppercase tracking-widest">
                        Change Image
                    </button>
                    <input type="hidden" name="image_url" id="val-image_url">
                    <p class="text-[10px] text-gray-400 mt-2 italic text-center">Images are optional for Category, Collection, and Brand types.</p>
                </div>

                {{-- Basics --}}
                <div class="grid grid-cols-1 gap-6 pt-2">
                    <div id="group-title" class="hidden">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Display Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="inpTitle" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#0082C3] outline-none text-sm font-medium" placeholder="e.g. NEW ARRIVALS">
                        <p class="text-[10px] text-gray-400 mt-1 italic">Required for Custom URLs.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Item Type <span class="text-red-500">*</span></label>
                        <select name="type" id="inpType" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#0082C3] outline-none text-sm" onchange="handleTypeChange(this.value)">
                            <option value="category">Category</option>
                            <option value="collection">Collection</option>
                            <option value="brand">Brand</option>
                            <option value="custom_url">Custom URL</option>
                        </select>
                    </div>

                    {{-- Dynamic Selects --}}
                    <div id="group-category" class="dynamic-group">
                        <label class="block text-xs font-bold text-indigo-500 uppercase mb-2">Link to Category</label>
                        <select name="linked_id_cat" id="inpCategory" data-searchable data-placeholder="Choose category..." class="w-full">
                            <option value="">-- Search --</option>
                            @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                        </select>
                    </div>

                    <div id="group-collection" class="dynamic-group hidden">
                        <label class="block text-xs font-bold text-emerald-500 uppercase mb-2">Link to Collection</label>
                        <select name="linked_id_col" id="inpCollection" data-searchable data-placeholder="Choose collection..." class="w-full">
                            <option value="">-- Search --</option>
                            @foreach($collections as $col) <option value="{{ $col->id }}">{{ $col->name }}</option> @endforeach
                        </select>
                    </div>

                    <div id="group-brand" class="dynamic-group hidden">
                        <label class="block text-xs font-bold text-purple-500 uppercase mb-2">Link to Brand</label>
                        <select name="linked_id_brand" id="inpBrand" data-searchable data-placeholder="Choose brand..." class="w-full">
                            <option value="">-- Search --</option>
                            @foreach($brands as $brand) <option value="{{ $brand->id }}">{{ $brand->name }}</option> @endforeach
                        </select>
                    </div>

                    <div id="group-custom_url" class="dynamic-group hidden">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Custom URL</label>
                        <input type="text" name="custom_url" id="inpUrl" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm" placeholder="/wholesale">
                    </div>

                    <div class="grid grid-cols-2 gap-6 pt-4 border-t border-gray-50 mt-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Badge Text</label>
                            <input type="text" name="badge_text" id="inpBadge" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm" placeholder="e.g. NEW">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Sort Order</label>
                            <input type="number" name="sort_order" id="inpSort" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm font-bold" value="0">
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Modal Footer --}}
        <div class="p-8 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
            <button onclick="closeModal()" class="px-6 py-2.5 text-sm font-bold text-gray-500 hover:text-gray-900 transition-colors uppercase tracking-widest">Cancel</button>
            <button type="submit" form="builderForm" class="px-10 py-2.5 bg-[#0082C3] hover:bg-[#006ba3] text-white rounded-lg font-bold transition-all shadow-sm uppercase tracking-widest text-xs">Save Item</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const API_URL = "{{ route('admin.home-circular-nav.index') }}";
    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
    
    const imagekit = new ImageKit({
        publicKey: "{{ \App\Models\Setting::get('imagekit_public_key', '') }}",
        urlEndpoint: "{{ \App\Models\Setting::get('imagekit_url_endpoint', '') }}",
        authenticationEndpoint: "{{ route('imagekit.auth') }}"
    });

    // --- Modal Interface ---

    function openAddModal() {
        resetForm();
        document.getElementById('modalTitle').textContent = 'Add Navigation Item';
        showModal();
    }

    function showModal() {
        const modal = document.getElementById('navItemModal');
        const content = document.getElementById('navItemModalContent');
        modal.classList.remove('hidden');
        content.offsetHeight;
        content.style.transform = 'translateX(0)';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('navItemModal');
        const content = document.getElementById('navItemModalContent');
        content.style.transform = 'translateX(100%)';
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 500);
    }

    function closeModalOnBackdrop(event) {
        if (event.target.id === 'navItemModal') closeModal();
    }

    function resetForm() {
        $('#builderForm')[0].reset();
        $('#itemId').val('');
        $('#upPreviewDesktop').empty();
        $('#val-image_url').val('');
        if (typeof searchableSelectInstances !== 'undefined') {
            searchableSelectInstances.forEach(i => i.setValue(''));
        }
        handleTypeChange('category');
    }

    // --- Form Logic ---

    function handleTypeChange(type) {
        $('.dynamic-group').addClass('hidden');
        $(`#group-${type}`).removeClass('hidden');

        if (type === 'custom_url') {
            $('#titleRequiredStar').removeClass('hidden');
        } else {
            $('#titleRequiredStar').addClass('hidden');
        }
    }

    function triggerUpload(field) {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.onchange = function(e) {
            const file = e.target.files[0];
            toast('Uploading image...', 'info');

            imagekit.upload({
                file: file,
                fileName: `nav_${Date.now()}.png`,
                folder: '/home/circular_nav'
            }, function(err, result) {
                if (!err) {
                    $(`#val-${field}`).val(result.url);
                    $('#upPreviewDesktop').html(`<img src="${result.url}">`);
                    toast('Upload success', 'success');
                } else {
                    toast(err.message, 'error');
                }
            });
        };
        input.click();
    }

    // --- CRUD ---

    function editItem(id) {
        resetForm();
        $.get(`${API_URL}/${id}`, function(res) {
            if(res.success) {
                const item = res.data;
                $('#itemId').val(item.id);
                $('#inpTitle').val(item.title);
                $('#inpBadge').val(item.badge_text);
                $('#inpSort').val(item.sort_order);
                $('#val-image_url').val(item.image_url);
                $('#inpUrl').val(item.custom_url);
                $('#inpType').val(item.type);
                
                if(item.type === 'category') setSearchableValue('inpCategory', item.linked_id);
                if(item.type === 'collection') setSearchableValue('inpCollection', item.linked_id);
                if(item.type === 'brand') setSearchableValue('inpBrand', item.linked_id);

                $('#upPreviewDesktop').html(item.image_url ? `<img src="${item.image_url}">` : '');
                
                document.getElementById('modalTitle').textContent = 'Update Item';
                handleTypeChange(item.type);
                showModal();
            }
        });
    }

    function setSearchableValue(id, value) {
        if (typeof searchableSelectInstances === 'undefined') return;
        const instance = searchableSelectInstances.find(i => i.select.id === id);
        if (instance) instance.setValue(value);
    }

    $('#builderForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#itemId').val();
        const url = id ? `${API_URL}/${id}` : API_URL;
        const method = id ? 'PUT' : 'POST';
        
        let formData = $(this).serializeArray();
        let data = {};
        formData.forEach(f => data[f.name] = f.value);
        
        const type = data.type;
        if(type === 'category') data.linked_id = data.linked_id_cat;
        if(type === 'collection') data.linked_id = data.linked_id_col;
        if(type === 'brand') data.linked_id = data.linked_id_brand;
        
        data.status = 1;

        $.ajax({
            url: url, method: method, data: data,
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
            success: function() { location.reload(); },
            error: function() { toast('Update Failed', 'error'); }
        });
    });

    function toggleStatus(id) {
        $.post(`${API_URL}/${id}/toggle-status`, { _token: CSRF_TOKEN });
    }

    function deleteItem(id) {
        if(confirm('Are you sure you want to delete this item?')) {
            $.ajax({
                url: `${API_URL}/${id}`, method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                success: function() { location.reload(); }
            });
        }
    }

    // Escape Key to Close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('navItemModal').classList.contains('hidden')) {
            closeModal();
        }
    });
</script>
@endpush
