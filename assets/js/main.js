/**
 * WordPress Lancaster — theme cycle + command palette.
 */
(function () {
	"use strict";

	/* ---------- Theme (system / light / dark) ---------- */

	var THEME_KEY = "wpl-theme";
	var THEME_ORDER = ["system", "light", "dark"];
	var THEME_ICONS = { system: "◐", light: "☀", dark: "☾" };
	var THEME_NAMES = { system: "System", light: "Light", dark: "Dark" };

	function storedTheme() {
		var t = null;
		try { t = localStorage.getItem(THEME_KEY); } catch (e) {}
		return THEME_ORDER.indexOf(t) > -1 ? t : "system";
	}

	function applyTheme(theme) {
		var resolved = theme;
		if (theme === "system") {
			resolved = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
		}
		document.documentElement.dataset.theme = resolved;
		var btn = document.querySelector("[data-wpl-theme-toggle]");
		if (btn) {
			btn.textContent = THEME_ICONS[theme];
			var label = "Theme: " + THEME_NAMES[theme] + " (click to change)";
			btn.setAttribute("aria-label", label);
			btn.setAttribute("title", label);
		}
	}

	function setTheme(theme) {
		try { localStorage.setItem(THEME_KEY, theme); } catch (e) {}
		applyTheme(theme);
	}

	function cycleTheme() {
		var current = storedTheme();
		setTheme(THEME_ORDER[(THEME_ORDER.indexOf(current) + 1) % THEME_ORDER.length]);
	}

	window.matchMedia("(prefers-color-scheme: dark)").addEventListener("change", function () {
		if (storedTheme() === "system") applyTheme("system");
	});

	/* ---------- Command palette ---------- */

	var config = window.wplPaletteConfig || {};
	var localmeetUrl = config.localmeetUrl || "https://localmeet.io/group/wordpress-lancaster";

	var overlay, input, list;
	var activeIdx = 0;

	function commands() {
		return [
			{ icon: "→", label: "Go to Meetups", hint: "section", run: function () { go("#meetup"); } },
			{ icon: "→", label: "Go to WordCamp", hint: "section", run: function () { go("#wordcamp"); } },
			{ icon: "→", label: "Go to Open Source", hint: "section", run: function () { go("#open-source"); } },
			{ icon: "→", label: "Go to Visit / venue", hint: "section", run: function () { go("#visit"); } },
			{ icon: "↑", label: "Back to top", hint: "section", run: function () { go("#top"); } },
			{ icon: "✓", label: "RSVP on LocalMeet", hint: "localmeet.io", run: function () { openUrl(localmeetUrl); } },
			{ icon: "⌂", label: "Browse past events", hint: "localmeet.io", run: function () { openUrl(localmeetUrl); } },
			{ icon: "☀", label: "Light theme", hint: "appearance", run: function () { setTheme("light"); closePalette(); } },
			{ icon: "☾", label: "Dark theme", hint: "appearance", run: function () { setTheme("dark"); closePalette(); } },
			{ icon: "◐", label: "Use system theme", hint: "appearance", run: function () { setTheme("system"); closePalette(); } },
			{ icon: "⌗", label: "LocalMeet on GitHub", hint: "github.com", run: function () { openUrl("https://github.com/austinginder/LocalMeet"); } },
			{ icon: "W", label: "WordPress.org", hint: "wordpress.org", run: function () { openUrl("https://wordpress.org"); } }
		];
	}

	function filtered() {
		var q = (input ? input.value : "").trim().toLowerCase();
		return commands().filter(function (c) {
			return !q || c.label.toLowerCase().indexOf(q) > -1 || c.hint.toLowerCase().indexOf(q) > -1;
		});
	}

	function go(hash) {
		closePalette();
		var el = document.querySelector(hash);
		if (el) {
			window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - 12, behavior: "smooth" });
		}
	}

	function openUrl(url) {
		closePalette();
		window.open(url, "_blank");
	}

	function openPalette() {
		if (!overlay) return;
		overlay.hidden = false;
		input.value = "";
		activeIdx = 0;
		renderList();
		setTimeout(function () { input.focus(); }, 30);
	}

	function closePalette() {
		if (overlay) overlay.hidden = true;
	}

	function togglePalette() {
		if (!overlay) return;
		if (overlay.hidden) { openPalette(); } else { closePalette(); }
	}

	function renderList() {
		var items = filtered();
		activeIdx = Math.max(0, Math.min(activeIdx, items.length - 1));
		list.textContent = "";

		if (!items.length) {
			var empty = document.createElement("p");
			empty.className = "wpl-palette-empty";
			empty.textContent = "No matching commands.";
			list.appendChild(empty);
			return;
		}

		items.forEach(function (cmd, i) {
			var btn = document.createElement("button");
			btn.type = "button";
			btn.className = "wpl-palette-item" + (i === activeIdx ? " is-active" : "");

			var main = document.createElement("span");
			main.className = "wpl-palette-item-main";
			var icon = document.createElement("span");
			icon.className = "wpl-palette-item-icon";
			icon.setAttribute("aria-hidden", "true");
			icon.textContent = cmd.icon;
			var label = document.createElement("span");
			label.textContent = cmd.label;
			main.appendChild(icon);
			main.appendChild(label);

			var hint = document.createElement("span");
			hint.className = "wpl-palette-item-hint";
			hint.textContent = cmd.hint;

			btn.appendChild(main);
			btn.appendChild(hint);
			btn.addEventListener("click", cmd.run);
			btn.addEventListener("mouseenter", function () {
				if (activeIdx !== i) {
					activeIdx = i;
					renderList();
				}
			});
			list.appendChild(btn);
		});
	}

	/* ---------- Wire up ---------- */

	document.addEventListener("DOMContentLoaded", function () {
		overlay = document.querySelector("[data-wpl-palette-overlay]");
		input = document.querySelector("[data-wpl-palette-input]");
		list = document.querySelector("[data-wpl-palette-list]");

		applyTheme(storedTheme());

		var themeBtn = document.querySelector("[data-wpl-theme-toggle]");
		if (themeBtn) themeBtn.addEventListener("click", cycleTheme);

		var paletteBtn = document.querySelector("[data-wpl-open-palette]");
		if (paletteBtn) paletteBtn.addEventListener("click", openPalette);

		if (overlay) {
			overlay.addEventListener("click", function (e) {
				if (e.target === overlay) closePalette();
			});
		}

		if (input) {
			input.addEventListener("input", function () {
				activeIdx = 0;
				renderList();
			});
			input.addEventListener("keydown", function (e) {
				var items = filtered();
				if (e.key === "ArrowDown") {
					e.preventDefault();
					activeIdx = Math.min(activeIdx + 1, items.length - 1);
					renderList();
				} else if (e.key === "ArrowUp") {
					e.preventDefault();
					activeIdx = Math.max(activeIdx - 1, 0);
					renderList();
				} else if (e.key === "Enter") {
					e.preventDefault();
					var cmd = items[Math.max(0, Math.min(activeIdx, items.length - 1))];
					if (cmd) cmd.run();
				}
			});
		}

		window.addEventListener("keydown", function (e) {
			if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === "k") {
				e.preventDefault();
				togglePalette();
			} else if (e.key === "Escape" && overlay && !overlay.hidden) {
				closePalette();
			}
		});
	});
})();
