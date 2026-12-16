document.documentElement.classList.add("js");

// Header: borda ao rolar + menu mobile
const header = document.querySelector(".header");
const menuButton = document.querySelector(".menu-button");

function setMenu(open) {
	header.classList.toggle("menu-open", open);
	menuButton.setAttribute("aria-expanded", open ? "true" : "false");
}
menuButton.addEventListener("click", () => setMenu(!header.classList.contains("menu-open")));
document.querySelectorAll(".nav a, .header-logo").forEach(link => {
	link.addEventListener("click", () => setMenu(false));
});
document.addEventListener("keydown", event => {
	if (event.key === "Escape") setMenu(false);
});

const onScroll = () => header.classList.toggle("scrolled", window.scrollY > 8);
window.addEventListener("scroll", onScroll, { passive: true });
onScroll();

// Animação de entrada
const revealItems = document.querySelectorAll(".reveal");
if ("IntersectionObserver" in window) {
	const observer = new IntersectionObserver(entries => {
		entries.forEach(entry => {
			if (!entry.isIntersecting) return;
			entry.target.classList.add("visible");
			observer.unobserve(entry.target);
		});
	}, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
	revealItems.forEach(item => observer.observe(item));
} else {
	revealItems.forEach(item => item.classList.add("visible"));
}

// Formulário de contato
const form = document.getElementById("contact-form");
const submitButton = form.querySelector("button[type=submit]");
const useCaptcha = submitButton.classList.contains("g-recaptcha");

function resetHelpers() {
	form.querySelectorAll(".helper").forEach(helper => {
		helper.classList.remove("active");
		helper.textContent = "";
	});
	form.querySelectorAll("[aria-invalid]").forEach(input => input.removeAttribute("aria-invalid"));
}

function showHelper(id, message) {
	const helper = document.getElementById(id + "Helper") || document.getElementById("otherHelper");
	helper.textContent = message;
	helper.classList.add("active");
	const input = document.getElementById(id);
	if (input) input.setAttribute("aria-invalid", "true");
}

async function onSubmit() {
	resetHelpers();
	submitButton.disabled = true;
	try {
		const response = await fetch("contact.php", { method: "POST", body: new FormData(form) });
		const data = await response.json();
		if (data.errors) data.errors.forEach(item => showHelper(item.input, item.message));
		if (data.success) {
			showHelper("success", data.success);
			form.reset();
		}
	} catch (error) {
		showHelper("other", "Não foi possível enviar agora. Tente novamente em instantes.");
	} finally {
		submitButton.disabled = false;
		if (useCaptcha && window.grecaptcha) grecaptcha.reset();
	}
}
window.onSubmit = onSubmit;

if (!useCaptcha) {
	form.addEventListener("submit", event => {
		event.preventDefault();
		onSubmit();
	});
}

// Mapa logístico: destaca a região ao passar o mouse/foco na lista ou no mapa
const routeMap = document.querySelector(".route-map");
if (routeMap) {
	const regionItems = document.querySelectorAll(".regions li[data-region]");
	const routes = routeMap.querySelectorAll(".route[data-region], .route-region[data-region]");
	const focusRegion = region => {
		routeMap.classList.toggle("has-focus", !!region);
		routes.forEach(route => route.classList.toggle("is-focus", route.dataset.region === region));
		regionItems.forEach(item => item.classList.toggle("is-focus", item.dataset.region === region));
	};
	[...regionItems, ...routeMap.querySelectorAll(".route[data-region]")].forEach(el => {
		el.addEventListener("mouseenter", () => focusRegion(el.dataset.region));
		el.addEventListener("mouseleave", () => focusRegion(null));
		el.addEventListener("focus", () => focusRegion(el.dataset.region));
		el.addEventListener("blur", () => focusRegion(null));
	});
}
