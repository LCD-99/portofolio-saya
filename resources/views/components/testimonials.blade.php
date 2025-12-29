<!-- Testimonials Section -->
<section class="testimonials reveal" id="testimonials">
    <h2 class="section-title reveal">CLIENT SATISFACTION</h2>
    <p class="section-subtitle reveal">What my clients say about working with me. Their success is my motivation.</p>

    <div class="sentiment-slider reveal">
        <div class="sentiment-header">
            <div class="sentiment-title">
                <h4>How was your experience?</h4>
                <span>Slide the indicator to rate the service</span>
            </div>
            <div class="sentiment-output">
                <span id="sentiment-face" aria-hidden="true">😃</span>
                <span id="sentiment-label">Happy</span>
            </div>
        </div>

        <div class="sentiment-faces" aria-hidden="true">
            <span class="sentiment-face" data-score="1">😡</span>
            <span class="sentiment-face" data-score="2">😕</span>
            <span class="sentiment-face" data-score="3">🙂</span>
            <span class="sentiment-face active" data-score="4">😃</span>
            <span class="sentiment-face" data-score="5">🤩</span>
        </div>

        <input type="range" class="sentiment-range" id="sentiment-range" min="1" max="5" step="1" value="4" aria-label="Customer sentiment slider">

        <div class="sentiment-scale">
            <span>Disappointed</span>
            <span>Neutral</span>
            <span>Very Happy</span>
        </div>
    </div>
    
    <div class="testimonials-grid stagger">
        <div class="testimonial-card">
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p class="testimonial-text">"Exceptional work! The website exceeded our expectations. Professional, responsive, and delivered on time. Highly recommend for any web development project."</p>
            <div class="testimonial-author">
                <h4>Megawati</h4>
                <span>CEO, Partai RedBull.</span>
            </div>
        </div>

        <div class="testimonial-card">
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p class="testimonial-text">"Amazing Laravel developer! Built our e-commerce platform with clean code and great performance. Very skilled in both frontend and backend development."</p>
            <div class="testimonial-author">
                <h4>Prabowo</h4>
                <span>Founder, Indonesia</span>
            </div>
        </div>

        <div class="testimonial-card">
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <p class="testimonial-text">"Outstanding service! Created a robust web application for our business. Great communication throughout the project and delivered exactly what we needed."</p>
            <div class="testimonial-author">
                <h4>Jokowi</h4>
                <span>Product Manager, Solo Keren</span>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const slider = document.getElementById('sentiment-range');
            const face = document.getElementById('sentiment-face');
            const label = document.getElementById('sentiment-label');
            const faces = document.querySelectorAll('.sentiment-face');

            const sentiments = {
                1: { emoji: '😡', text: 'Very Disappointed' },
                2: { emoji: '😕', text: 'Not Satisfied' },
                3: { emoji: '🙂', text: 'Okay' },
                4: { emoji: '😃', text: 'Happy' },
                5: { emoji: '🤩', text: 'Very Happy' }
            };

            const update = (value) => {
                const { emoji, text } = sentiments[value] || sentiments[4];
                face.textContent = emoji;
                label.textContent = text;
                faces.forEach(el => {
                    el.classList.toggle('active', el.dataset.score === value);
                });
            };

            slider.addEventListener('input', (e) => update(e.target.value));
            update(slider.value);
        })();
    </script>
</section>
