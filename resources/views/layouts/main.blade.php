<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No Need A Week | Premium Grooming Experience</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        :root {
            --color-cream: #F9F7F2; 
            --color-red: #C1121F;   
            --color-black: #121212;
            --slider-pos: 50%;
        }

        .font-header { font-family: 'Archivo Black', sans-serif; }

        /* STEP 2: Custom Cursor CSS */
        body, a, button, input, select { cursor: none !important; }
        .cursor-dot { 
            width: 8px; height: 8px; background-color: var(--color-red); 
            position: fixed; border-radius: 50%; pointer-events: none; 
            z-index: 100000; transform: translate(-50%, -50%); 
        }
        .cursor-outline { 
            width: 40px; height: 40px; border: 2px solid var(--color-red); 
            position: fixed; border-radius: 50%; pointer-events: none; 
            z-index: 99999; transition: transform 0.2s ease-out; 
            transform: translate(-50%, -50%); 
        }

        /* STEP 3 REFINED: Smooth Pre-loader CSS */
        #preloader {
            position: fixed; inset: 0; background-color: var(--color-cream);
            z-index: 999999; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            /* Kurva Expo: Sangat elegan saat melesat ke atas */
            transition: transform 1.2s cubic-bezier(1, 0, 0, 1);
        }

        .loader-img-box {
            width: 280px; height: 280px; overflow: hidden;
            border-radius: 24px; margin-bottom: 30px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.12);
            background-color: #eee;
            position: relative;
        }

        /* Animasi Cross-Fade untuk gambar loading */
        .loader-img-box img {
            width: 100%; height: 100%; object-fit: cover;
            position: absolute; inset: 0;
            opacity: 0;
            transition: opacity 0.3s ease-in-out, transform 0.5s ease;
            transform: scale(1.1);
        }

        .loader-img-box img.active {
            opacity: 1;
            transform: scale(1);
        }

        #loader-percentage { 
            font-family: 'Archivo Black', sans-serif; 
            font-size: 4rem; color: var(--color-black); 
            font-variant-numeric: tabular-nums; /* Mencegah teks bergoyang */
        }

        .preloader-hidden { transform: translateY(-100%); }

        body { font-family: 'Inter', sans-serif; background-color: var(--color-cream); color: var(--color-black); }
        
        /* Texture Overlay */
        body::before { 
            content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background-image: url('https://www.transparenttextures.com/patterns/asfalt-dark.png'); 
            opacity: 0.05; pointer-events: none; z-index: 50; 
        }

        /* Gallery, Slider & Modal Logic CSS */
        .ba-container { position: relative; width: 100%; aspect-ratio: 16/9; overflow: hidden; border: 4px solid white; background-color: #222; }
        .ba-img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; display: block; pointer-events: none; }
        .ba-before-wrapper { 
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 2; 
            clip-path: inset(0 calc(100% - var(--slider-pos)) 0 0); 
        }
        .ba-line { position: absolute; top: 0; bottom: 0; left: var(--slider-pos); width: 4px; background: white; z-index: 3; transform: translateX(-50%); pointer-events: none; }
        .ba-slider-input { position: absolute; inset: 0; z-index: 10; width: 100%; height: 100%; opacity: 0; cursor: col-resize; margin: 0; }
        
        .filter-btn.active { background-color: var(--color-red) !important; color: white !important; border-color: var(--color-red) !important; }
        .modal { transition: opacity 0.3s ease, visibility 0.3s ease; z-index: 70; }
        .modal.active { opacity: 1; visibility: visible; }
        .input-error { border-color: var(--color-red) !important; background-color: #fff1f2 !important; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .animate-show { animation: fadeInUp 0.7s forwards; }
    </style>
</head>
<body class="overflow-hidden">

    <div id="preloader">
        <div class="loader-img-box">
            </div>
        <div id="loader-percentage">0%</div>
    </div>

    <div class="cursor-dot" id="cursor-dot"></div>
    <div class="cursor-outline" id="cursor-outline"></div>

    {{-- CONTENT --}}
    @yield('content')

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        // --- 1. GLOBAL FUNCTIONS ---
        
        function filterGallery(category) {
            const buttons = document.querySelectorAll('.filter-btn');
            const items = document.querySelectorAll('.gallery-item');

            buttons.forEach(btn => {
                btn.classList.remove('active');
                if (btn.getAttribute('onclick')?.includes(`'${category}'`)) btn.classList.add('active');
            });

            let delay = 0;
            items.forEach((item) => {
                item.style.display = 'none';
                item.classList.remove('animate-show');
                item.style.opacity = '0';

                if (category === 'all' || item.classList.contains(category)) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.classList.add('animate-show');
                        item.style.opacity = '1';
                    }, delay * 70);
                    delay++;
                }
            });
        }

        function toggleModal(serviceName = '') {
            const modal = document.getElementById('bookingModal');
            const serviceText = document.getElementById('selectedService');
            const serviceInput = document.getElementById('serviceInput');
            
            if (serviceName && serviceText) {
                serviceText.innerText = serviceName;
                if(serviceInput) serviceInput.value = serviceName;
            }
            
            if(modal) {
                modal.classList.toggle('active');
                document.body.style.overflow = modal.classList.contains('active') ? 'hidden' : 'auto';
            }
        }

        // --- 2. MAIN INITIALIZATION ---
        document.addEventListener('DOMContentLoaded', () => {
            
            // AOS Init
            AOS.init({ duration: 1000, once: true, offset: 100 });

            // REFINED Smooth Pre-loader Logic
            const images = [
                "{{ asset('img/mullet.png') }}", "{{ asset('img/low.jpeg') }}", 
                "{{ asset('img/ash.jpeg') }}", "{{ asset('img/api.jpeg') }}", 
                "{{ asset('img/wolf.jpeg') }}"
            ];
            
            const loaderBox = document.querySelector('.loader-img-box');
            const percentageText = document.getElementById('loader-percentage');
            const preloader = document.getElementById('preloader');

            // Pre-append images untuk transisi smooth
            images.forEach((src, index) => {
                const img = document.createElement('img');
                img.src = src;
                if(index === 0) img.classList.add('active');
                loaderBox.appendChild(img);
            });

            const allLoaderImgs = loaderBox.querySelectorAll('img');
            let imgIdx = 0, currentPct = 0;

            // Interval Ganti Gambar (Cross-Fade)
            const imgInt = setInterval(() => {
                allLoaderImgs[imgIdx].classList.remove('active');
                imgIdx = (imgIdx + 1) % allLoaderImgs.length;
                allLoaderImgs[imgIdx].classList.add('active');
            }, 200);

            // Interval Persentase (Non-Linear untuk efek dramatis)
            const countInt = setInterval(() => {
                // Melambat saat mendekati 100%
                let increment = Math.max(1, Math.floor((100 - currentPct) / 10));
                currentPct += increment;

                if (currentPct >= 100) {
                    currentPct = 100;
                    clearInterval(countInt); clearInterval(imgInt);
                    setTimeout(() => {
                        preloader.classList.add('preloader-hidden');
                        document.body.classList.remove('overflow-hidden');
                    }, 600);
                }
                percentageText.innerText = currentPct + "%";
            }, 80);

            // Custom Cursor Logic
            const dot = document.getElementById('cursor-dot');
            const outline = document.getElementById('cursor-outline');
            window.addEventListener('mousemove', (e) => {
                dot.style.left = e.clientX + 'px';
                dot.style.top = e.clientY + 'px';
                outline.animate({ left: `${e.clientX}px`, top: `${e.clientY}px` }, { duration: 500, fill: "forwards" });
            });

            // Slider Logic
            const baSlider = document.getElementById('ba-slider');
            const baContainer = document.getElementById('ba-container');
            if(baSlider && baContainer) {
                baSlider.addEventListener('input', (e) => {
                    baContainer.style.setProperty('--slider-pos', `${e.target.value}%`);
                });
            }

            // Init Gallery
            filterGallery('all');
        });

        // AJAX Booking Submit
        const bookingForm = document.getElementById('bookingForm');
        if(bookingForm) {
            bookingForm.addEventListener('submit', function(e) {
                e.preventDefault();
                fetch("{{ route('booking.store') }}", {
                    method: "POST",
                    body: new FormData(this),
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                })
                .then(res => res.json())
                .then(data => {
                    alert('MANTAP! ' + data.message);
                    toggleModal();
                    this.reset();
                })
                .catch(() => alert('Gagal! Cek MySQL/Database Anda.'));
            });
        }
    </script>
</body>
</html>