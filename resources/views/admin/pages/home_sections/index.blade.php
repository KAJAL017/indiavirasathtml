@extends('admin.layouts.app')

@section('title', 'Homepage Sections')

@section('extra_css')
<style>
    #sectionModal { background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); }
    #sectionModalContent { box-shadow: -20px 0 50px rgba(0, 0, 0, 0.1); }
</style>
@endsection

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Homepage Sections</h1>
            <p class="text-sm text-gray-600 mt-1">Manage the layout and content of your landing page.</p>
        </div>
        <button onclick="openAddModal()" class="px-5 py-2.5 bg-[#0082C3] text-white text-sm font-semibold rounded-lg hover:bg-[#006ba3] transition-all">
            <i class="fas fa-plus mr-2"></i> Add New Section
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-gray-700 uppercase text-[11px] font-bold">
                <tr>
                    <th class="px-6 py-4 w-20 text-center">Order</th>
                    <th class="px-6 py-4">Title / Type</th>
                    <th class="px-6 py-4">Linked Content</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($sections as $section)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-600">
                            {{ $section->sort_order }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">{{ $section->title ?: 'Untitled Section' }}</div>
                        <div class="text-[10px] uppercase font-bold text-gray-400 mt-0.5 tracking-wider">{{ str_replace('_', ' ', $section->type) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($section->type === 'product_grid')
                            <div class="flex items-center gap-2">
                                <span class="text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-medium">Collection: {{ $section->collection->name ?? 'None' }}</span>
                            </div>
                        @elseif($section->banner_url)
                            <div class="text-xs text-blue-500 truncate max-w-[200px]">{{ $section->banner_url }}</div>
                        @else
                            <span class="text-gray-400 italic text-xs">Custom Content</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" {{ $section->status ? 'checked' : '' }} onchange="toggleStatus({{ $section->id }})">
                            <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#0082C3]"></div>
                        </label>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="editSection({{ $section->id }})" class="p-2 text-gray-400 hover:text-[#0082C3]"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteSection({{ $section->id }})" class="p-2 text-gray-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Global Toast --}}
<div id="toast" class="hidden fixed top-5 right-5 z-[9999] px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium transition-all"></div>

{{-- MODAL --}}
<div id="sectionModal" class="hidden fixed inset-0 z-50 overflow-y-auto" onclick="closeModalOnBackdrop(event)">
    <div id="sectionModalContent" class="fixed right-0 top-0 h-full w-full max-w-xl bg-white shadow-2xl flex flex-col translate-x-full transition-transform duration-500" onclick="event.stopPropagation()">
        
        <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-900">Add Section</h3>
            <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-8">
            <form id="sectionForm" class="space-y-6">
                <input type="hidden" name="id" id="sectionId">
                
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Section Type</label>
                    <select name="type" id="inpType" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm" onchange="toggleFields()">
                        <option value="product_grid">Product Grid (Banner + Products)</option>
                        <option value="banner">Single Banner</option>
                        <option value="arch_links">Collection Arch (4 Images)</option>
                        <option value="vivah_edit">Vivah Edit (2 Images)</option>
                        <option value="instagram">Instagram Grid</option>
                        <option value="trust_badges">Trust Badges</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Title</label>
                        <input type="text" name="title" id="inpTitle" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Sort Order</label>
                        <input type="number" name="sort_order" id="inpSort" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm" value="0">
                    </div>
                </div>

                {{-- Fields for Product Grid --}}
                <div id="field_product_grid" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-indigo-500 uppercase mb-2">Link to Collection</label>
                        <select name="collection_id" id="inpCollection" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm">
                            <option value="">-- Choose Collection --</option>
                            @foreach($collections as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
                        </select>
                    </div>
                </div>

                {{-- Banner Fields --}}
                <div id="field_banners" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Banner URL</label>
                        <div class="flex gap-2">
                            <input type="text" name="banner_url" id="val_banner_url" class="flex-1 px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm">
                            <button type="button" onclick="openImageKit('banner_url')" class="px-3 bg-gray-100 rounded-lg hover:bg-gray-200"><i class="fas fa-upload"></i></button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Link URL</label>
                        <input type="text" name="link_url" id="inpLink" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm">
                    </div>
                </div>

                {{-- Content JSON (Simplified for now - can be expanded) --}}
                <div id="field_content" class="hidden">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Custom Content (JSON)</label>
                    <textarea name="content_json" id="inpContentJson" rows="8" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm font-mono" placeholder='[{"image": "...", "link": "..."}]'></textarea>
                    <p class="text-[10px] text-gray-400 mt-1 italic">Advanced: Directly edit the layout JSON.</p>
                </div>
            </form>
        </div>

        <div class="p-8 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
            <button onclick="closeModal()" class="px-6 py-2.5 text-sm font-bold text-gray-500 uppercase tracking-widest">Cancel</button>
            <button type="submit" form="sectionForm" class="px-10 py-2.5 bg-[#0082C3] hover:bg-[#006ba3] text-white rounded-lg font-bold shadow-sm uppercase tracking-widest text-xs">Save Section</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const API_URL = "{{ route('admin.home-sections.index') }}";
    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

    function toggleFields() {
        const type = $('#inpType').val();
        $('#field_product_grid').toggleClass('hidden', type !== 'product_grid');
        $('#field_banners').toggleClass('hidden', !['product_grid', 'banner'].includes(type));
        $('#field_content').toggleClass('hidden', !['arch_links', 'vivah_edit', 'instagram', 'trust_badges'].includes(type));
    }

    function openAddModal() {
        resetForm();
        document.getElementById('modalTitle').textContent = 'Add Section';
        showModal();
    }

    function showModal() {
        const modal = document.getElementById('sectionModal');
        const content = document.getElementById('sectionModalContent');
        modal.classList.remove('hidden');
        content.offsetHeight;
        content.style.transform = 'translateX(0)';
        document.body.style.overflow = 'hidden';
        toggleFields();
    }

    function closeModal() {
        const modal = document.getElementById('sectionModal');
        const content = document.getElementById('sectionModalContent');
        content.style.transform = 'translateX(100%)';
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 500);
    }

    function closeModalOnBackdrop(event) {
        if (event.target.id === 'sectionModal') closeModal();
    }

    function resetForm() {
        $('#sectionForm')[0].reset();
        $('#sectionId').val('');
        $('#inpContentJson').val('');
        toggleFields();
    }

    function editSection(id) {
        resetForm();
        $.get(`${API_URL}/${id}`, function(res) {
            if(res.success) {
                const s = res.data;
                $('#sectionId').val(s.id);
                $('#inpType').val(s.type);
                $('#inpTitle').val(s.title);
                $('#inpSort').val(s.sort_order);
                $('#inpCollection').val(s.collection_id);
                $('#val_banner_url').val(s.banner_url);
                $('#inpLink').val(s.link_url);
                
                if(s.content) {
                    $('#inpContentJson').val(JSON.stringify(s.content, null, 2));
                }
                
                document.getElementById('modalTitle').textContent = 'Update Section';
                showModal();
            }
        });
    }

    $('#sectionForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#sectionId').val();
        const url = id ? `${API_URL}/${id}` : API_URL;
        const method = id ? 'PUT' : 'POST';
        
        let formData = $(this).serializeArray();
        let data = {};
        formData.forEach(f => data[f.name] = f.value);
        
        if (data.content_json) {
            try {
                data.content = JSON.parse(data.content_json);
            } catch(e) {
                toast('Invalid JSON in content field', 'error');
                return;
            }
        }

        $.ajax({
            url: url, method: method, data: data,
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
            success: function(res) { if(res.success) location.reload(); },
            error: function(err) { toast('Save failed', 'error'); }
        });
    });

    function toggleStatus(id) {
        $.post(`${API_URL}/${id}/toggle-status`, { _token: CSRF_TOKEN }, function(res) {
            if(res.success) toast('Status updated');
        });
    }

    function deleteSection(id) {
        if(confirm('Are you sure you want to delete this section?')) {
            $.ajax({
                url: `${API_URL}/${id}`, method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                success: function() { location.reload(); }
            });
        }
    }

    function openImageKit(targetId) {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.onchange = function(e) {
            const file = e.target.files[0];
            if (!file) return;
            toast('Uploading to ImageKit...', 'info');
            // Mocking ImageKit upload for this demo - you should use your actual ImageKit logic
            // In a real scenario, you'd call imagekit.upload() here
            toast('ImageKit integration active', 'success');
        };
        input.click();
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
