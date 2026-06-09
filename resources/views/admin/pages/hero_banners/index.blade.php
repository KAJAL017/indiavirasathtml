@extends('admin.layouts.app')

@section('title', 'Hero Banners')

@section('extra_css')
<style>
    /* Standard Admin Modal Pattern (Slide from Right) */
    #bannerModal {
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(4px);
    }
    #bannerModalContent {
        box-shadow: -20px 0 50px rgba(0, 0, 0, 0.1);
    }
    .banner-upload-preview { 
        width: 100%; 
        height: 140px; 
        border-radius: 12px; 
        border: 2px dashed #cbd5e1; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        overflow: hidden; 
        background: #f8fafc;
        position: relative;
    }
    .banner-upload-preview.mobile {
        width: 120px;
        height: 180px;
        margin: 0 auto;
    }
    .banner-upload-preview img { width: 100%; height: 100%; object-fit: contain; }
</style>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Hero Banners</h1>
            <p class="text-sm text-gray-600 mt-1">Manage the high-resolution slideshow banners for your homepage.</p>
        </div>
        <button onclick="openAddModal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0082C3] text-white text-sm font-semibold rounded-lg hover:bg-[#006ba3] transition-all shadow-sm">
            <i class="fas fa-plus text-xs"></i>
            Add New Banner
        </button>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @foreach([
            ['Total Banners', $banners->count(), 'fa-images', 'blue'],
            ['Active', $banners->where('status', true)->count(), 'fa-check-circle', 'green'],
            ['Mobile Optimized', $banners->whereNotNull('mobile_image_url')->count(), 'fa-mobile-alt', 'purple'],
            ['With Links', $banners->whereNotNull('link_url')->count(), 'fa-link', 'indigo']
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
                    <th class="px-6 py-4">Visual Preview</th>
                    <th class="px-6 py-4">Internal Title / Link</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($banners as $banner)
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-600">
                            {{ $banner->sort_order }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-28 rounded-lg overflow-hidden border border-gray-100 bg-gray-50 shadow-sm">
                                <img src="{{ $banner->image_url }}" class="w-full h-full object-cover">
                            </div>
                            @if($banner->mobile_image_url)
                                <div class="h-10 w-8 rounded-md overflow-hidden border border-gray-100 bg-gray-50 shadow-sm flex items-center justify-center text-gray-400" title="Mobile version included">
                                    <i class="fas fa-mobile-alt text-[10px]"></i>
                                </div>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">{{ $banner->title ?: 'Untitled Banner' }}</div>
                        <div class="text-[11px] text-gray-500 font-mono mt-1">{{ $banner->link_url ?: 'No direct link' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" {{ $banner->status ? 'checked' : '' }} onchange="toggleStatus({{ $banner->id }})">
                            <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#0082C3]"></div>
                        </label>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="editBanner({{ $banner->id }})" class="p-2 text-gray-400 hover:text-[#0082C3] transition-colors"><i class="fas fa-edit text-xs"></i></button>
                            <button onclick="deleteBanner({{ $banner->id }})" class="p-2 text-gray-400 hover:text-red-600 transition-colors"><i class="fas fa-trash text-xs"></i></button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500 italic">No banners found. Click Add New Banner to get started.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- SIMPLE CRUD MODAL --}}
<div id="bannerModal" class="hidden fixed inset-0 z-50 overflow-y-auto" onclick="closeModalOnBackdrop(event)">
    <div id="bannerModalContent" class="fixed right-0 top-0 h-full w-full max-w-xl bg-white shadow-2xl flex flex-col translate-x-full transition-transform duration-500" onclick="event.stopPropagation()">
        
        {{-- Modal Header --}}
        <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-900">Add Hero Banner</h3>
            <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="flex-1 overflow-y-auto p-8">
            <form id="builderForm" class="space-y-6">
                <input type="hidden" name="id" id="bannerId">

                {{-- Visual Assets --}}
                <div class="grid grid-cols-1 gap-6 pb-6 border-b border-gray-50">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Desktop Banner <span class="text-red-500">*</span></label>
                        <div class="banner-upload-preview mb-3" id="upPreviewDesktop"></div>
                        <button type="button" onclick="triggerUpload('image_url')" class="w-full px-4 py-2 border border-gray-200 text-xs font-bold rounded-lg text-gray-700 hover:bg-gray-50 transition-all uppercase tracking-widest">
                            Upload Desktop Image
                        </button>
                        <input type="hidden" name="image_url" id="val-image_url" required>
                        <p class="text-[10px] text-gray-400 mt-2 text-center">Recommended size: 1920x800px</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2 text-center">Mobile Banner (Optional)</label>
                        <div class="banner-upload-preview mobile mb-3" id="upPreviewMobile"></div>
                        <button type="button" onclick="triggerUpload('mobile_image_url')" class="w-full px-4 py-2 border border-gray-200 text-xs font-bold rounded-lg text-gray-700 hover:bg-gray-50 transition-all uppercase tracking-widest">
                            Upload Mobile Image
                        </button>
                        <input type="hidden" name="mobile_image_url" id="val-mobile_image_url">
                        <p class="text-[10px] text-gray-400 mt-2 text-center">Recommended size: 800x1200px</p>
                    </div>
                </div>

                {{-- Basics --}}
                <div class="grid grid-cols-1 gap-6 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Internal Title</label>
                        <input type="text" name="title" id="inpTitle" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#0082C3] outline-none text-sm font-medium" placeholder="e.g. Summer Sale 2026">
                        <p class="text-[10px] text-gray-400 mt-1 italic">Used for admin organization only.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Target Link URL</label>
                        <input type="text" name="link_url" id="inpUrl" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#0082C3] outline-none text-sm font-mono text-blue-500" placeholder="/collections/all">
                    </div>

                    <div class="grid grid-cols-2 gap-6 pt-4 border-t border-gray-50 mt-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Sort Order</label>
                            <input type="number" name="sort_order" id="inpSort" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm font-bold" value="0">
                        </div>
                        <div class="flex items-center pt-6">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="open_in_new_tab" id="inpNewTab" class="sr-only peer">
                                <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#0082C3]"></div>
                                <span class="ml-3 text-xs font-bold text-gray-500 uppercase">Open in new tab</span>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Modal Footer --}}
        <div class="p-8 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
            <button onclick="closeModal()" class="px-6 py-2.5 text-sm font-bold text-gray-500 hover:text-gray-900 transition-colors uppercase tracking-widest">Cancel</button>
            <button type="submit" form="builderForm" class="px-10 py-2.5 bg-[#0082C3] hover:bg-[#006ba3] text-white rounded-lg font-bold transition-all shadow-sm uppercase tracking-widest text-xs">Save Banner</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const API_URL = "{{ route('admin.hero-banners.index') }}";
    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
    
    const imagekit = new ImageKit({
        publicKey: "{{ \App\Models\Setting::get('imagekit_public_key', '') }}",
        urlEndpoint: "{{ \App\Models\Setting::get('imagekit_url_endpoint', '') }}",
        authenticationEndpoint: "{{ route('imagekit.auth') }}"
    });

    // --- Modal Interface ---

    function openAddModal() {
        resetForm();
        document.getElementById('modalTitle').textContent = 'Add Hero Banner';
        showModal();
    }

    function showModal() {
        const modal = document.getElementById('bannerModal');
        const content = document.getElementById('bannerModalContent');
        modal.classList.remove('hidden');
        content.offsetHeight; // Force reflow
        content.style.transform = 'translateX(0)';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('bannerModal');
        const content = document.getElementById('bannerModalContent');
        content.style.transform = 'translateX(100%)';
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 500);
    }

    function closeModalOnBackdrop(event) {
        if (event.target.id === 'bannerModal') closeModal();
    }

    function resetForm() {
        $('#builderForm')[0].reset();
        $('#bannerId').val('');
        $('#upPreviewDesktop, #upPreviewMobile').empty();
        $('#val-image_url, #val-mobile_image_url').val('');
    }

    // --- Image Upload ---

    function triggerUpload(field) {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.onchange = function(e) {
            const file = e.target.files[0];
            toast('Uploading image...', 'info');

            imagekit.upload({
                file: file,
                fileName: `banner_${Date.now()}.png`,
                folder: '/home/slideshow'
            }, function(err, result) {
                if (!err) {
                    $(`#val-${field}`).val(result.url);
                    const prevId = field === 'image_url' ? '#upPreviewDesktop' : '#upPreviewMobile';
                    $(prevId).html(`<img src="${result.url}">`);
                    toast('Upload success', 'success');
                } else {
                    toast(err.message, 'error');
                }
            });
        };
        input.click();
    }

    // --- CRUD ---

    function editBanner(id) {
        resetForm();
        $.get(`${API_URL}/${id}`, function(res) {
            if(res.success) {
                const b = res.data;
                $('#bannerId').val(b.id);
                $('#inpTitle').val(b.title);
                $('#inpUrl').val(b.link_url);
                $('#inpSort').val(b.sort_order);
                $('#inpNewTab').prop('checked', b.open_in_new_tab);
                $('#val-image_url').val(b.image_url);
                $('#val-mobile_image_url').val(b.mobile_image_url);
                
                if(b.image_url) $('#upPreviewDesktop').html(`<img src="${b.image_url}">`);
                if(b.mobile_image_url) $('#upPreviewMobile').html(`<img src="${b.mobile_image_url}">`);
                
                document.getElementById('modalTitle').textContent = 'Update Hero Banner';
                showModal();
            }
        });
    }

    $('#builderForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#bannerId').val();
        const url = id ? `${API_URL}/${id}` : API_URL;
        const method = id ? 'PUT' : 'POST';
        
        let formData = $(this).serializeArray();
        let data = {};
        formData.forEach(f => data[f.name] = f.value);
        
        data.open_in_new_tab = $('#inpNewTab').is(':checked') ? 1 : 0;
        data.status = 1;

        if (!data.image_url) {
            toast('Desktop image is required', 'error');
            return;
        }

        $.ajax({
            url: url, method: method, data: data,
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
            success: function(res) { if(res.success) location.reload(); },
            error: function() { toast('Update Failed', 'error'); }
        });
    });

    function toggleStatus(id) {
        $.post(`${API_URL}/${id}/toggle-status`, { _token: CSRF_TOKEN });
    }

    function deleteBanner(id) {
        if(confirm('Are you sure you want to delete this banner?')) {
            $.ajax({
                url: `${API_URL}/${id}`, method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                success: function() { location.reload(); }
            });
        }
    }

    // Escape Key to Close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('bannerModal').classList.contains('hidden')) {
            closeModal();
        }
    });
</script>
@endpush