@extends('layouts.main')

@section('content')

<nav class="fixed w-full z-40 px-6 md:px-12 py-3 flex justify-between items-center bg-[#F9F7F2]/95 backdrop-blur-md border-b border-gray-200">
    <div class="flex flex-col items-center justify-center leading-none">
        <img src="{{ asset('img/logo baru.png.png') }}" alt="Logo" class="h-14 w-auto object-contain mb-1">
        <div class="text-center uppercase">
            <h1 class="text-gray-900 font-black text-[15px] md:text-[17px] tracking-tighter">No Need A Week</h1>
            <p class="text-gray-500 font-bold text-[8px] md:text-[9px] tracking-[0.2em] mt-[2px]">Get Sharp. Precision Cuts.</p>
        </div>
    </div>
    <div class="hidden md:flex gap-10 items-center">
        <a href="#home" class="text-xs font-bold tracking-widest hover:text-[#C1121F] transition uppercase">Home</a>
        <a href="#services" class="text-xs font-bold tracking-widest hover:text-[#C1121F] transition uppercase">Services</a>
        <a href="#gallery" class="text-xs font-bold tracking-widest hover:text-[#C1121F] transition uppercase">Gallery</a>
        <a href="#team" class="text-xs font-bold tracking-widest hover:text-[#C1121F] transition uppercase">Team</a>
    </div>
    <button onclick="toggleModal('General Booking')" class="bg-[#C1121F] text-white text-[10px] font-black tracking-widest px-8 py-4 uppercase hover:bg-black transition">
        Book Now
    </button>
</nav>

<section id="home" class="relative min-h-screen flex items-center justify-center pt-20">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1605497788044-5a32c7078486?q=80&w=1920&auto=format&fit=crop" class="w-full h-full object-cover opacity-20 grayscale" alt="Barbershop background">
    </div>
    <div class="max-w-7xl w-full px-6 z-10 text-center">
        <h4 class="text-[#C1121F] font-bold text-xs tracking-[0.5em] uppercase mb-6">Est. 2024 // Jakarta</h4>
        <h1 class="font-header text-5xl md:text-8xl lg:text-9xl leading-none uppercase tracking-tighter mb-8">
            Find your <span class="text-[#C1121F]">hair</span>,<br>
            Find <span class="text-[#C1121F]">yourself</span>.
        </h1>
    </div>
</section>

<div class="bg-[#C1121F] text-white py-4 overflow-hidden border-y-2 border-black whitespace-nowrap flex">
    <div class="animate-marquee inline-block font-header text-2xl uppercase tracking-tighter pl-4">
        BOOK NOW // GET SHARP // PRECISION CUTS // NO NEED A WEEK // JAKARTA'S FINEST // MODERN MULLET //&nbsp;
    </div>
    <div class="animate-marquee inline-block font-header text-2xl uppercase tracking-tighter">
        BOOK NOW // GET SHARP // PRECISION CUTS // NO NEED A WEEK // JAKARTA'S FINEST // MODERN MULLET //&nbsp;
    </div>
</div>

<section class="py-24 bg-black text-white px-6">
    <div class="max-w-5xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div>
                <h4 class="text-[#C1121F] font-bold text-xs tracking-widest uppercase mb-4">// Precision Reveal</h4>
                <h2 class="font-header text-4xl md:text-6xl uppercase tracking-tighter">The Transformation</h2>
            </div>
            <p class="text-gray-400 text-[10px] max-w-xs uppercase font-bold tracking-widest text-right">Geser slider untuk melihat hasil presisi kami.</p>
        </div>

        <div class="ba-container" id="ba-container" style="--slider-pos: 50%;">
            <img src="{{ asset('img/ggg (1).jpeg') }}" class="ba-img ba-after" alt="After haircut">
            <div class="ba-before-wrapper">
                <img src="{{ asset('img/ggg (2).jpeg') }}" class="ba-img" alt="Before haircut">
            </div>
            <div class="ba-line"></div>
            <input type="range" min="0" max="100" value="50" class="ba-range" id="ba-slider">
        </div>
    </div>
</section>

<section id="services" class="py-32 px-6 md:px-12 bg-white">
    <div class="max-w-4xl mx-auto">
        <div class="mb-24">
            <h4 class="text-[#C1121F] font-bold text-xs tracking-[0.4em] uppercase mb-4">Our Menu</h4>
            <h2 class="font-header text-5xl md:text-8xl uppercase leading-none tracking-tighter">Treatments</h2>
        </div>
        <div class="space-y-12">
            @php $treatments = [['name' => 'Signature Cut', 'price' => '85K'], ['name' => 'Beard Sculpt', 'price' => '45K'], ['name' => 'Creative Coloring', 'price' => '150K+'], ['name' => 'The Full Exp.', 'price' => '120K']]; @endphp
            @foreach($treatments as $t)
            <div onclick="toggleModal('{{ $t['name'] }}')" class="flex justify-between items-start border-b border-black/10 pb-8 group cursor-pointer hover:border-[#C1121F] transition-all">
                <h3 class="font-header text-2xl md:text-4xl uppercase group-hover:text-[#C1121F] transition-colors">{{ $t['name'] }}</h3>
                <span class="font-header text-2xl md:text-4xl group-hover:text-[#C1121F] transition-colors">{{ $t['price'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="gallery" class="py-32 px-6 md:px-12 bg-[#F9F7F2]">
    <div class="max-w-7xl mx-auto text-center">
        <h2 class="font-header text-4xl md:text-6xl uppercase mb-10">We Help You <span class="text-[#C1121F]">Find Haircut</span></h2>
        <div class="flex flex-wrap justify-center gap-3 mb-16">
            <button onclick="filterGallery('all')" class="filter-btn active px-6 py-2 border border-black/10 font-bold text-[10px] uppercase rounded-full transition">All Tags</button>
            <button onclick="filterGallery('mullet')" class="filter-btn px-6 py-2 bg-white border border-black/10 font-bold text-[10px] uppercase rounded-full transition">Mullet</button>
            <button onclick="filterGallery('coloring')" class="filter-btn px-6 py-2 bg-white border border-black/10 font-bold text-[10px] uppercase rounded-full transition">Coloring</button>
            <button onclick="filterGallery('sidepart')" class="filter-btn px-6 py-2 bg-white border border-black/10 font-bold text-[10px] uppercase rounded-full transition">Side Part</button>
            <button onclick="filterGallery('fade')" class="filter-btn px-6 py-2 bg-white border border-black/10 font-bold text-[10px] uppercase rounded-full transition">Fade</button>
        </div>
        <div id="galleryGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
            // NOTE: Pastikan semua gambar ini ada di public/img/ Anda
            $items = [
                ['tag'=>'mullet','src'=>'mullet.png','name'=>'Modern Mullet'], ['tag'=>'mullet','src'=>'low.jpeg','name'=>'Low Fade Mullet'], ['tag'=>'fade','src'=>'skin fade (1).jpeg','name'=>'Skin Fade'], ['tag'=>'sidepart','src'=>'side part (1).jpeg','name'=>'Classic Side Part'],
                ['tag'=>'fade','src'=>'low tap.jpeg','name'=>'Low Taper Fade'], ['tag'=>'mullet','src'=>'wolf.jpeg','name'=>'Wolf Cut Mullet'], ['tag'=>'fade','src'=>'Hig.jpeg','name'=>'High Fade'], ['tag'=>'fade','src'=>'mid.jpeg','name'=>'Mid Fade'],
                ['tag'=>'coloring','src'=>'ash.jpeg','name'=>'Ashes Grey'], ['tag'=>'sidepart','src'=>'messy.jpeg','name'=>'Messy Side Part'], ['tag'=>'mullet','src'=>'munet.jpeg','name'=>'Wolf Cut Mullet'], ['tag'=>'coloring','src'=>'api.jpeg','name'=>'Blonde Fire'],
                ['tag'=>'coloring','src'=>'api2.jpeg','name'=>'Blonde Fire II'], ['tag'=>'sidepart','src'=>'NAT.jpeg','name'=>'Natural Side Part'], ['tag'=>'coloring','src'=>'2.jpeg','name'=>'Layering Color'], ['tag'=>'sidepart','src'=>'EXEC.jpeg','name'=>'Executive Side Part']
            ];
            @endphp
            @foreach($items as $i)
            <div class="gallery-item {{ $i['tag'] }} aspect-[3/4] relative group overflow-hidden bg-white rounded-sm">
                <img src="{{ asset('img/'.$i['src']) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $i['name'] }}">
                <div class="absolute bottom-4 left-4 bg-black text-white px-3 py-1 font-bold text-[10px] uppercase">{{ $i['name'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-32 bg-white px-6 text-center">
    <div class="max-w-7xl mx-auto">
        <h2 class="font-header text-5xl md:text-8xl uppercase mb-20 tracking-tighter">Voice of the Streets</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-10 bg-[#F9F7F2] border-t-8 border-black">
                <p class="font-bold italic text-sm mb-6">"Presisinya gila. Gak perlu nunggu seminggu buat ngerasa cocok."</p>
                <p class="font-header text-xs uppercase">— Rizky K.</p>
            </div>
            <div class="p-10 bg-[#F9F7F2] border-t-8 border-[#C1121F]">
                <p class="font-bold italic text-sm mb-6">"Barber paling ngerti bentuk muka di Jakarta."</p>
                <p class="font-header text-xs uppercase">— Andi W.</p>
            </div>
            <div class="p-10 bg-[#F9F7F2] border-t-8 border-black">
                <p class="font-bold italic text-sm mb-6">"Service Signature Cut-nya juara."</p>
                <p class="font-header text-xs uppercase">— Dimas S.</p>
            </div>
        </div>
    </div>
</section>

<section id="team" class="py-32 px-6 md:px-12 bg-[#F9F7F2]">
    <div class="max-w-7xl mx-auto text-center">
        <h2 class="font-header text-5xl md:text-7xl uppercase mb-20 tracking-tighter">Meet Our Capsters</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @foreach(['Arjuna Wijaya' => 'A1 (1).jpeg', 'Bayu Pratama' => 'A1 (2).jpeg', 'Candra Putra' => 'A1 (3).jpeg'] as $name => $img)
            <div class="group">
                <div class="aspect-[4/5] overflow-hidden rounded-sm mb-6 grayscale group-hover:grayscale-0 transition duration-700 border-b-8 border-black group-hover:border-[#C1121F]">
                    <img src="{{ asset('img/'.$img) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $name }}">
                </div>
                <h3 class="font-header text-2xl uppercase group-hover:text-[#C1121F]">{{ $name }}</h3>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-32 px-6 md:px-12 bg-white">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-12">
        <div class="md:w-1/2">
            <h2 class="font-header text-5xl md:text-6xl uppercase mb-6 leading-tight">Siap Menemukan Potonganmu?</h2>
            <button onclick="toggleModal('General Booking')" class="bg-[#C1121F] text-white px-10 py-5 font-header text-[10px] uppercase tracking-widest hover:bg-black transition">Book Appointment</button>
        </div>
        </div>
</section>

<footer class="bg-black text-white py-12 px-6 text-center border-t border-white/10">
    <p class="text-[10px] font-bold tracking-widest uppercase opacity-40">&copy; 2024 NO NEED A WEEK. ALL RIGHTS RESERVED.</p>
</footer>

<div id="bookingModal" class="modal fixed inset-0 z-[60] flex items-center justify-center invisible opacity-0 p-4 text-black">
    <div onclick="toggleModal()" class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>
    <div class="modal-content relative bg-[#F9F7F2] w-full max-w-xl p-8 md:p-12 shadow-2xl rounded-sm">
        <button onclick="toggleModal()" class="absolute top-6 right-6 font-header text-xl">✕</button>
        <h2 class="font-header text-3xl uppercase mb-10 tracking-tighter">Book Reservation</h2>

        <form id="bookingForm" class="space-y-6 text-left">
            @csrf
            <div>
                <label class="block text-[10px] font-black uppercase mb-2">Nama Lengkap</label>
                <input type="text" name="customer_name" id="customerName" class="w-full bg-white border border-black/10 p-4 outline-none focus:border-[#C1121F]" placeholder="Masukkan nama Anda" required>
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase mb-2">Nomor WhatsApp</label>
                <input type="text" name="phone_number" id="phoneNumber" class="w-full bg-white border border-black/10 p-4 outline-none focus:border-[#C1121F]" placeholder="Contoh: 08123456789" required>
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase mb-2">Selected Treatment</label>
                <p id="selectedService" class="text-[#C1121F] font-header text-xl uppercase tracking-widest">Signature Cut</p>
                <input type="hidden" name="service_name" id="serviceInput" value="Signature Cut">
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase mb-2">Appointment Date</label>
                <input type="date" name="appointment_date" id="bookDate" class="w-full bg-white border border-black/10 p-4 outline-none" required>
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase mb-2">Choose Your Craftsman</label>
                <select name="barber_name" id="bookBarber" class="w-full bg-white border border-black/10 p-4 outline-none" required>
                    <option value="">Select Barber</option>
                    <option value="Arjuna Wijaya">Arjuna Wijaya</option>
                    <option value="Bayu Pratama">Bayu Pratama</option>
                    <option value="Candra Putra">Candra Putra</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-black text-white font-header py-5 uppercase tracking-widest hover:bg-[#C1121F] transition">Confirm Now</button>
        </form>
    </div>
</div>

@endsection

{{-- CSS TAMBAHAN UNTUK MARQUEE DAN SLIDER --}}
<style>
    /* [FIX 2] CSS Animasi Marquee (Running Text) */
    @keyframes marquee {
        0% { transform: translateX(0%); }
        100% { transform: translateX(-100%); }
    }

    .animate-marquee {
        display: inline-block;
        /* Atur kecepatan di sini (20s) */
        animation: marquee 20s linear infinite;
    }

    /* CSS Slider Before/After */
    .ba-container { position: relative; width: 100%; aspect-ratio: 16/9; overflow: hidden; border: 4px solid white; background-color: #222; }
    .ba-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; display: block; pointer-events: none; }
    .ba-after { z-index: 1; }
    .ba-before-wrapper { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 2; clip-path: inset(0 calc(100% - var(--slider-pos)) 0 0); }
    .ba-line { position: absolute; top: 0; bottom: 0; left: var(--slider-pos); width: 4px; background: white; z-index: 3; transform: translateX(-50%); pointer-events: none; }
    .ba-range { position: absolute; inset: 0; z-index: 10; width: 100%; height: 100%; opacity: 0; cursor: col-resize; margin: 0; }

    /* Modal transition */
    .modal { transition: opacity 0.3s ease, visibility 0.3s ease; }
    .modal.active { opacity: 1; visibility: visible; }
</style>

{{-- JAVASCRIPT TAMBAHAN --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Logic Slider Before/After
        const sliderInput = document.getElementById('ba-slider');
        const container = document.getElementById('ba-container');
        if(sliderInput) {
            sliderInput.addEventListener('input', (e) => {
                container.style.setProperty('--slider-pos', `${e.target.value}%`);
            });
        }

        // Logic Booking Form AJAX
        const bookingForm = document.getElementById('bookingForm');
        if(bookingForm) {
            bookingForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);

                // Pastikan route 'booking.store' sudah didefinisikan di web.php
                fetch("{{ route('booking.store') }}", {
                    method: "POST",
                    body: formData,
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        alert('MANTAP! ' + data.message);
                        toggleModal();
                        this.reset();
                    } else {
                         alert('Gagal: ' + JSON.stringify(data.errors));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Waduh, gagal kirim data ke database. Cek console browser.');
                });
            });
        }
    });

    // Logic Modal Toggle
    function toggleModal(serviceName = '') {
        const modal = document.getElementById('bookingModal');
        if (serviceName) {
            document.getElementById('selectedService').innerText = serviceName;
            document.getElementById('serviceInput').value = serviceName;
        }
        modal.classList.toggle('active');
        document.body.style.overflow = modal.classList.contains('active') ? 'hidden' : 'auto';
    }

    // Logic Filter Gallery (Sederhana)
    function filterGallery(category) {
        const items = document.querySelectorAll('.gallery-item');
        const buttons = document.querySelectorAll('.filter-btn');

        buttons.forEach(btn => btn.classList.remove('active', 'bg-[#C1121F]', 'text-white'));
        event.target.classList.add('active', 'bg-[#C1121F]', 'text-white');

        items.forEach(item => {
            if (category === 'all' || item.classList.contains(category)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>