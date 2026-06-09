@extends('admin.layouts.app')

@section('title', 'Shoppable Reels')

@section('extra_css')
<style>
    /* Standard Admin Modal Pattern */
    #reelModal {
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(4px);
    }
    #reelModalContent {
        box-shadow: -20px 0 50px rgba(0, 0, 0, 0.1);
    }
    .reel-upload-preview { 
        width: 140px; 
        height: 250px; 
        border-radius: 12px; 
        border: 2px dashed #cbd5e1; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        overflow: hidden; 
        background: #f8fafc;
        margin: 0 auto;
    }
    .reel-upload-preview video { width: 100%; height: 100%; object-fit: cover; }
</style>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Shoppable Reels</h1>
            <p class="text-sm text-gray-600 mt-1">Manage vertical video reels and link them to your catalog.</p>
        </div>
        <button onclick="openAddModal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0082C3] text-white text-sm font-semibold rounded-lg hover:bg-[#006ba3] transition-all shadow-sm">
            <i class="fas fa-plus text-xs"></i>
            Add New Reel
        </button>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach([
            ['Total Reels', $reels->count(), 'fa-video', 'blue'],
            ['Active', $reels->where('status', true)->count(), 'fa-check-circle', 'green'],
            ['Linked to Products', $reels->whereNotNull('product_id')->count(), 'fa-link', 'indigo']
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
                    <th class="px-6 py-4">Video URL</th>
                    <th class="px-6 py-4">Linked Product</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($reels as $reel)
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-600">
                            {{ $reel->sort_order }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-mono text-xs text-blue-500 max-w-[200px] truncate">
                        <a href="{{ $reel->video_url }}" target="_blank" class="hover:underline" title="{{ $reel->video_url }}">{{ Str::limit($reel->video_url, 40) }}</a>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">{{ $reel->product ? $reel->product->name : 'Unknown Product' }}</div>
                        <div class="text-[10px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded uppercase font-bold tracking-wider inline-flex items-center gap-1 mt-1">
                            <i class="fas fa-box text-[8px]"></i> Linked Product
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" {{ $reel->status ? 'checked' : '' }} onchange="toggleStatus({{ $reel->id }})">
                            <div class="w-10 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#0082C3]"></div>
                        </label>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="editReel({{ $reel->id }})" class="p-2 text-gray-400 hover:text-[#0082C3] transition-colors"><i class="fas fa-edit text-xs"></i></button>
                            <button onclick="deleteReel({{ $reel->id }})" class="p-2 text-gray-400 hover:text-red-600 transition-colors"><i class="fas fa-trash text-xs"></i></button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500 italic">No reels found. Click Add New Reel to get started.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Global Toast --}}
<div id="toast" class="hidden fixed top-5 right-5 z-[9999] px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium transition-all"></div>

{{-- SIMPLE CRUD MODAL --}}
<div id="reelModal" class="hidden fixed inset-0 z-50 overflow-y-auto" onclick="closeModalOnBackdrop(event)">
    <div id="reelModalContent" class="fixed right-0 top-0 h-full w-full max-w-xl bg-white shadow-2xl flex flex-col translate-x-full transition-transform duration-500" onclick="event.stopPropagation()">
        
        {{-- Modal Header --}}
        <div class="px-8 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-900">Add Reel</h3>
            <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 text-gray-400 transition-colors">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="flex-1 overflow-y-auto p-8">
            <form id="builderForm" class="space-y-6">
                <input type="hidden" name="id" id="reelId">

                {{-- Video Upload --}}
                <div class="flex flex-col items-center pb-6 border-b border-gray-50">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-4 text-center w-full">Reel Video <span class="text-red-500">*</span></label>
                    <div class="reel-upload-preview mb-4" id="upPreviewDesktop"></div>
                    <button type="button" onclick="triggerVideoUpload('video_url')" class="px-4 py-2 border border-gray-200 text-xs font-bold rounded-lg text-gray-700 hover:bg-gray-50 transition-all uppercase tracking-widest">
                        Upload Video
                    </button>
                    <input type="hidden" name="video_url" id="val-video_url" required>
                    <p class="text-[10px] text-gray-400 mt-2 italic text-center w-full">Recommended aspect ratio: 9:16 (vertical). Max size 20MB.</p>
                </div>

                {{-- Link/Content --}}
                <div class="grid grid-cols-1 gap-6 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-indigo-500 uppercase mb-2">Link to Product <span class="text-red-500">*</span></label>
                        <select name="product_id" id="inpProduct" data-searchable data-placeholder="Choose product..." class="w-full" required>
                            <option value="">-- Choose Product --</option>
                            @foreach($products as $product) <option value="{{ $product->id }}">{{ $product->name }}</option> @endforeach
                        </select>
                        <p class="text-[10px] text-gray-400 mt-1 italic">Title, price, and frontend link are automatically synced from this product.</p>
                    </div>

                    <div class="border-t border-gray-50 pt-4 mt-4">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Sort Order</label>
                        <input type="number" name="sort_order" id="inpSort" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 outline-none text-sm font-bold" value="0">
                    </div>
                </div>
            </form>
        </div>

        {{-- Modal Footer --}}
        <div class="p-8 border-t border-gray-100 bg-gray-50 flex items-center justify-end gap-3">
            <button onclick="closeModal()" class="px-6 py-2.5 text-sm font-bold text-gray-500 hover:text-gray-900 transition-colors uppercase tracking-widest">Cancel</button>
            <button type="submit" form="builderForm" class="px-10 py-2.5 bg-[#0082C3] hover:bg-[#006ba3] text-white rounded-lg font-bold transition-all shadow-sm uppercase tracking-widest text-xs">Save Reel</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const API_URL = "{{ route('admin.home-reels.index') }}";
    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
    
    const imagekit = new ImageKit({
        publicKey: "{{ \App\Models\Setting::get('imagekit_public_key', '') }}",
        urlEndpoint: "{{ \App\Models\Setting::get('imagekit_url_endpoint', '') }}",
        authenticationEndpoint: "{{ parse_url(route('imagekit.auth'), PHP_URL_PATH) }}"
    });

    // --- Modal Interface ---

    function openAddModal() {
        resetForm();
        document.getElementById('modalTitle').textContent = 'Add Reel';
        showModal();
    }

    function showModal() {
        const modal = document.getElementById('reelModal');
        const content = document.getElementById('reelModalContent');
        modal.classList.remove('hidden');
        content.offsetHeight; // Force reflow
        content.style.transform = 'translateX(0)';
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        const modal = document.getElementById('reelModal');
        const content = document.getElementById('reelModalContent');
        content.style.transform = 'translateX(100%)';
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 500);
    }

    function closeModalOnBackdrop(event) {
        if (event.target.id === 'reelModal') closeModal();
    }

    function resetForm() {
        $('#builderForm')[0].reset();
        $('#reelId').val('');
        $('#upPreviewDesktop').empty();
        $('#val-video_url').val('');
        if (typeof searchableSelectInstances !== 'undefined') {
            searchableSelectInstances.forEach(i => {
                if(i.select.id === 'inpProduct') i.setValue('');
            });
        }
    }

    // --- Video Upload ---

    function triggerVideoUpload(field) {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'video/*';
        input.onchange = function(e) {
            const file = e.target.files[0];
            toast('Uploading video...', 'info');

            // Manual fetch to ensure session cookies are sent correctly
            fetch("{{ parse_url(route('imagekit.auth'), PHP_URL_PATH) }}")
                .then(response => response.json())
                .then(authParams => {
                    imagekit.upload({
                        file: file,
                        fileName: `reel_${Date.now()}.mp4`,
                        folder: '/home/reels',
                        token: authParams.token,
                        signature: authParams.signature,
                        expire: authParams.expire
                    }, function(err, result) {
                        if (!err) {
                            $(`#val-${field}`).val(result.url);
                            $('#upPreviewDesktop').html(`<video src="${result.url}" controls></video>`);
                            toast('Upload success', 'success');
                        } else {
                            toast(err.message, 'error');
                        }
                    });
                })
                .catch(error => {
                    console.error('Auth fetch error:', error);
                    toast('Failed to fetch authentication parameters', 'error');
                });
        };
        input.click();
    }

    // --- CRUD ---

    function editReel(id) {
        resetForm();
        $.get(`${API_URL}/${id}`, function(res) {
            if(res.success) {
                const b = res.data;
                $('#reelId').val(b.id);
                $('#val-video_url').val(b.video_url);
                $('#inpSort').val(b.sort_order);
                
                if(b.product_id) {
                    if (typeof searchableSelectInstances !== 'undefined') {
                        const instance = searchableSelectInstances.find(i => i.select.id === 'inpProduct');
                        if (instance) instance.setValue(b.product_id);
                    } else {
                        $('#inpProduct').val(b.product_id);
                    }
                }
                
                if(b.video_url) $('#upPreviewDesktop').html(`<video src="${b.video_url}" controls></video>`);
                
                document.getElementById('modalTitle').textContent = 'Update Reel';
                showModal();
            }
        });
    }

    $('#builderForm').on('submit', function(e) {
        e.preventDefault();
        const id = $('#reelId').val();
        const url = id ? `${API_URL}/${id}` : API_URL;
        const method = id ? 'PUT' : 'POST';
        
        let formData = $(this).serializeArray();
        let data = {};
        formData.forEach(f => data[f.name] = f.value);
        
        data.status = 1;

        if (!data.video_url) {
            toast('Video URL is required', 'error');
            return;
        }
        
        if (!data.product_id) {
            toast('Please link a product', 'error');
            return;
        }

        $.ajax({
            url: url, method: method, data: data,
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
            success: function(res) { if(res.success) location.reload(); },
            error: function(err) { 
                let msg = 'Update Failed';
                if(err.responseJSON && err.responseJSON.errors) {
                    msg = Object.values(err.responseJSON.errors)[0][0];
                }
                toast(msg, 'error'); 
            }
        });
    });

    function toggleStatus(id) {
        $.post(`${API_URL}/${id}/toggle-status`, { _token: CSRF_TOKEN }, function(res) {
            if(res.success) toast('Status updated');
            else toast('Failed to update status', 'error');
        });
    }

    function deleteReel(id) {
        if(confirm('Are you sure you want to delete this reel?')) {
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
            type === 'success' ? 'bg-green-600' : 
            type === 'error' ? 'bg-red-600' : 
            'bg-blue-600'
        }`;
        el.classList.remove('hidden');
        setTimeout(() => el.classList.add('hidden'), 3000);
    }

    // Escape Key to Close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('reelModal').classList.contains('hidden')) {
            closeModal();
        }
    });
</script>
@endpush