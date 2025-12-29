import './bootstrap';

// Rotating hero phrases + scroll-triggered reveals
document.addEventListener('DOMContentLoaded', () => {
	const rotatingEl = document.querySelector('.rotating');

	if (rotatingEl) {
		let phrases = [];
		try {
			const raw = rotatingEl.dataset.phrases;
			if (raw) {
				phrases = JSON.parse(raw);
			}
		} catch (e) {
			// Fallback if data-phrases isn't valid JSON
		}

		if (!Array.isArray(phrases) || phrases.length === 0) {
			phrases = [rotatingEl.textContent.trim() || 'A PROFESSIONAL'];
		}

		let index = 0;
		const intervalMs = 2500;

		// Ensure initial text is set
		rotatingEl.textContent = phrases[index];

		setInterval(() => {
			index = (index + 1) % phrases.length;
			rotatingEl.classList.add('fade-out');
			setTimeout(() => {
				rotatingEl.textContent = phrases[index];
				rotatingEl.classList.remove('fade-out');
				rotatingEl.classList.add('fade-in');
				setTimeout(() => {
					rotatingEl.classList.remove('fade-in');
				}, 300);
			}, 300);
		}, intervalMs);
	}

	const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const revealables = document.querySelectorAll('.reveal, .stagger');

	if (revealables.length) {
		revealables.forEach((el) => {
			if (el.classList.contains('stagger')) {
				[...el.children].forEach((child, idx) => child.style.setProperty('--i', idx));
			}
		});

		if (prefersReducedMotion) {
			revealables.forEach((el) => el.classList.add('is-visible'));
			return;
		}

		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.2, rootMargin: '0px 0px -5% 0px' }
		);

		revealables.forEach((el) => observer.observe(el));
	}

	// WhatsApp contact form handler
	const contactForm = document.getElementById('contactForm');
	if (contactForm) {
		contactForm.addEventListener('submit', (e) => {
			e.preventDefault();

			const name = document.getElementById('contactName').value;
			const email = document.getElementById('contactEmail').value;
			const phone = document.getElementById('contactPhone').value;
			const message = document.getElementById('contactMessage').value;

			const whatsappNumber = '6282138477084';
			const whatsappMessage = `*New Contact Form Submission*%0A%0A*Name:* ${encodeURIComponent(name)}%0A*Email:* ${encodeURIComponent(email)}%0A*Phone:* ${encodeURIComponent(phone)}%0A%0A*Message:*%0A${encodeURIComponent(message)}`;

			const whatsappURL = `https://wa.me/${whatsappNumber}?text=${whatsappMessage}`;
			window.open(whatsappURL, '_blank');

			// Optional: Reset form after submission
			contactForm.reset();
		});
	}
});
