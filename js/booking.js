document.addEventListener("DOMContentLoaded", function () {
	// 1. SELEKTOR
	const dateInputs = document.querySelectorAll(
		'.elementor-date-field, input[type="date"]',
	);
	const inField = document.querySelector('[name="form_fields[checkin]"]');
	const outField = document.querySelector('[name="form_fields[checkout]"]');
	const guestField = document.querySelector('[name="form_fields[inputguest]"]');
	const villaField = document.querySelector(
		'[name="form_fields[inputvillas]"]',
	);

	const guestSelect = document.getElementById("form-field-inputguestmobile");
	const submitBtn = document.getElementById("btn-wa-submit");

	const alertOverlay = document.getElementById("custom-alert");
	const alertMessage = document.getElementById("custom-alert-message");
	const alertClose = document.getElementById("custom-alert-close");

	// 2. FUNGSI ALERT
	const showAlert = (text) => {
		alertMessage.innerText = text;
		alertOverlay.classList.add("is-active");
		document.body.style.overflow = "hidden";
	};

	alertClose.addEventListener("click", () => {
		alertOverlay.classList.remove("is-active");
		document.body.style.overflow = "";
	});

	// 3. LOGIKA OVERLAY INPUT
	dateInputs.forEach((input) => {
		const parent = input.parentElement;
		if (!parent) return;

		parent.style.position = "relative";

		// Buat Teks Placeholder Custom
		const textOverlay = document.createElement("div");
		textOverlay.className = "custom-date-placeholder";
		textOverlay.innerText = input.getAttribute("placeholder") || "Select Date";

		Object.assign(textOverlay.style, {
			position: "absolute",
			left: "20px",
			top: "50%",
			transform: "translateY(-50%)",
			color: "#ffffff",
			pointerEvents: "none",
			zIndex: "1",
			fontSize: "15px",
			transition: "opacity 0.2s",
		});

		// Buat Icon Custom (Hanya satu SVG putih)
		const iconDiv = document.createElement("div");
		iconDiv.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>`;

		Object.assign(iconDiv.style, {
			position: "absolute",
			right: "20px",
			top: "50%",
			transform: "translateY(-50%)",
			pointerEvents: "none",
			zIndex: "1",
		});

		parent.appendChild(textOverlay);
		parent.appendChild(iconDiv);

		const handleUpdate = () => {
			if (input.value !== "") {
				textOverlay.style.opacity = "0";
				input.classList.add("has-value");
			} else {
				textOverlay.style.opacity = "1";
				input.classList.remove("has-value");
			}
		};

		input.addEventListener("input", handleUpdate);
		input.addEventListener("change", handleUpdate);
		handleUpdate();
	});

	// 4. LOGIKA MINIMAL TANGGAL
	if (inField) {
		// Dapatkan tanggal hari ini secara lokal
		const today = new Date();
		const yyyy = today.getFullYear();
		const mm = String(today.getMonth() + 1).padStart(2, "0");
		const dd = String(today.getDate()).padStart(2, "0");
		const todayStr = `${yyyy}-${mm}-${dd}`;

		// Set agar tanggal check-in minimal adalah hari ini
		inField.setAttribute("min", todayStr);
	}

	if (inField && outField) {
		inField.addEventListener("change", function () {
			if (inField.value) {
				const checkInDate = new Date(inField.value);
				checkInDate.setDate(checkInDate.getDate() + 1);

				// Format minimal check-out date secara lokal
				const outYyyy = checkInDate.getFullYear();
				const outMm = String(checkInDate.getMonth() + 1).padStart(2, "0");
				const outDd = String(checkInDate.getDate()).padStart(2, "0");
				const minOutDate = `${outYyyy}-${outMm}-${outDd}`;

				outField.setAttribute("min", minOutDate);

				if (outField.value && outField.value < minOutDate) {
					outField.value = "";
					outField.dispatchEvent(new Event("change"));
				}
			}
		});
	}

	// 5. SUBMIT WHATSAPP
	if (submitBtn) {
		submitBtn.addEventListener("click", function (e) {
			e.preventDefault();

			const valIn = inField ? inField.value : "";
			const valOut = outField ? outField.value : "";
			let valGuestRaw =
				guestField && guestField.value
					? guestField.value
					: guestSelect
						? guestSelect.value
						: "";

			if (!valIn) return showAlert("Please select your check-in date first!");
			if (!valOut) return showAlert("Please select your check-out date first!");

			const valGuest = valGuestRaw.replace(/[^0-9]/g, "");
			if (!valGuest || valGuestRaw === "Guest Number")
				return showAlert("Please enter the number of guests!");

			let valVillaRaw = villaField?.value || "";

			if (!valVillaRaw || valVillaRaw === "Villas Name") {
				return showAlert("Please select your Villas first!");
			}

			const formatDate = (dateStr) => {
				const date = new Date(dateStr);
				return date.toLocaleDateString("en-GB", {
					day: "numeric",
					month: "short",
					year: "numeric",
				});
			};

			console.log("Villa Raw", valVillaRaw);

			console.log("Guest Raw", valGuest);

			const phone = "628113888565";
			const message = encodeURIComponent(
				`Hello The Pala Ubud Resort, I'd like to check availability:
                
                in Villas: ${valVillaRaw}
                Check-in: ${formatDate(valIn)}
                Check-out: ${formatDate(valOut)}
                Guests: ${valGuest} Persons`,
			);

			window.open(
				`https://api.whatsapp.com/send?phone=${phone}&text=${message}`,
				"_blank",
			);
		});
	}
});
