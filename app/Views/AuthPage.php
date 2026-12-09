<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Landly | Access</title>
	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<style>
		:root {
			--green-900: #0c1a1b;
			--green-800: #14312c;
			--green-700: #1e4b43;
			--cream-100: #f7f2e9;
			--cream-200: #efe7d8;
			--white: #ffffff;
			--accent: #caa46e;
			--accent-soft: #8bbfae;
			--shadow: rgba(5, 18, 18, 0.3);
			--glow: rgba(202, 164, 110, 0.28);
		}

		* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
			font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif;
		}

		body {
			background: var(--green-900);
			color: var(--cream-100);
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 15px;
			overflow-x: hidden;
		}

		a {
			color: inherit;
			text-decoration: none;
		}

		/* Main Auth Container */
		.auth-container {
			--panel-width: 50%;
			width: 100%;
			max-width: 1100px;
			display: flex;
			border-radius: 32px;
			overflow: hidden;
			box-shadow: 0 40px 80px rgba(0, 0, 0, 0.4);
			position: relative;
			background: linear-gradient(180deg, #f7f2e9 0%, #efe7d8 100%);
		}

		/* Default: Stack on mobile */
		.auth-container {
			flex-direction: column;
			height: auto;
			min-height: 100%;
		}

		/* Desktop: Side-by-side layout */
		@media (min-width: 992px) {
			.auth-container {
				flex-direction: row;
				height: 650px;
				--panel-width: 50%;
			}
		}

		/* Left Panel - Branding/Info */
		.info-panel {
			flex: 0 0 100%;
			position: relative;
			display: flex;
			flex-direction: column;
			justify-content: center;
			padding: 30px 20px;
			background: 
				linear-gradient(135deg, rgba(12, 26, 27, 0.85) 0%, rgba(20, 49, 44, 0.75) 100%),
				url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80');
			background-size: cover;
			background-position: center;
			overflow: hidden;
			z-index: 2;
			min-height: 250px;
		}

		@media (min-width: 768px) {
			.info-panel {
				padding: 40px 30px;
				min-height: 300px;
			}
		}

		@media (min-width: 992px) {
			.info-panel {
				flex: 0 0 var(--panel-width);
				max-width: var(--panel-width);
				padding: 50px;
				min-height: auto;
			}
		}

		.info-panel::before {
			content: '';
			position: absolute;
			inset: 0;
			backdrop-filter: blur(8px);
			z-index: -1;
		}

		.info-panel::after {
			content: '';
			position: absolute;
			inset: 0;
			background: radial-gradient(circle at 30% 70%, rgba(202, 164, 110, 0.15) 0%, transparent 50%);
			pointer-events: none;
		}

		.brand {
			display: flex;
			align-items: center;
			gap: 14px;
			font-weight: 700;
			font-size: 1.4rem;
			letter-spacing: 1px;
			margin-bottom: 30px;
			position: relative;
			z-index: 1;
		}

		.brand-badge {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 100px;
			max-width: 100px;
			height: auto;
			max-height: 100px;
			overflow: hidden;
			box-shadow: 0 8px 25px rgba(202, 164, 110, 0.3);
		}

		.brand-badge .brand-logo {
			width: 100px;
			height: 100%;
			max-height: 100px;
			object-fit: contain;
			display: block;
		}

		.info-panel h1 {
			font-family: 'Playfair Display', Georgia, serif;
			font-style: italic;
			font-size: 1.8rem;
			font-weight: 600;
			line-height: 1.2;
			margin-bottom: 20px;
			position: relative;
			z-index: 1;
		}

		@media (min-width: 768px) {
			.info-panel h1 {
				font-size: 2.2rem;
			}
		}

		@media (min-width: 992px) {
			.info-panel h1 {
				font-size: 2.8rem;
			}
		}

		.info-panel .tagline {
			color: rgba(247, 242, 233, 0.8);
			font-size: 0.95rem;
			line-height: 1.7;
			margin-bottom: 35px;
			max-width: 400px;
			position: relative;
			z-index: 1;
		}

		.features-list {
			display: none;
			flex-direction: column;
			gap: 16px;
			position: relative;
			z-index: 1;
		}

		@media (min-width: 992px) {
			.features-list {
				display: flex;
			}
		}

		.feature-item {
			display: flex;
			align-items: center;
			gap: 14px;
			color: rgba(247, 242, 233, 0.9);
			font-size: 0.95rem;
		}

		.feature-item svg {
			width: 22px;
			height: 22px;
			stroke: var(--accent);
			fill: none;
			stroke-width: 2;
			flex-shrink: 0;
		}

		.back-link {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-top: 40px;
			padding: 12px 24px;
			border-radius: 999px;
			border: 1px solid rgba(255, 255, 255, 0.2);
			color: var(--cream-100);
			font-size: 0.9rem;
			font-weight: 500;
			transition: all 0.3s ease;
			position: relative;
			z-index: 1;
		}

		.back-link:hover {
			background: rgba(255, 255, 255, 0.1);
			border-color: rgba(255, 255, 255, 0.3);
			transform: translateX(-5px);
		}

		.back-link svg {
			width: 18px;
			height: 18px;
			stroke: currentColor;
			fill: none;
			stroke-width: 2;
		}

		/* Right Panel - Forms */
		.form-panel {
			flex: 0 0 100%;
			background: linear-gradient(180deg, #f7f2e9 0%, #efe7d8 100%);
			display: flex;
			align-items: center;
			justify-content: center;
			position: relative;
			overflow: visible;
			padding: 20px;
			min-height: auto;
		}

		@media (min-width: 768px) {
			.form-panel {
				padding: 30px;
			}
		}

		@media (min-width: 992px) {
			.form-panel {
				flex: 0 0 var(--panel-width);
				max-width: var(--panel-width);
				padding: 0;
			}
		}

		/* Sliding Overlay */
		.sliding-overlay {
			display: none !important;
		}

		@media (min-width: 992px) {
			.sliding-overlay {
				display: flex !important;
				position: absolute;
				top: 0;
				left: var(--panel-width);
				width: var(--panel-width);
				height: 100%;
				background: 
					linear-gradient(135deg, rgba(12, 26, 27, 0.9) 0%, rgba(20, 49, 44, 0.85) 100%),
					url('https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80');
				background-size: cover;
				background-position: center;
				flex-direction: column;
				justify-content: center;
				align-items: center;
				padding: 50px;
				text-align: center;
				transform: translateX(100%);
				transition: transform 0.7s cubic-bezier(0.68, -0.15, 0.32, 1.15);
				z-index: 20;
			}

			.sliding-overlay::before {
				content: '';
				position: absolute;
				inset: 0;
				backdrop-filter: blur(10px);
				z-index: -1;
			}

			.auth-container.signup-mode .sliding-overlay {
				transform: translateX(-100%);
			}
		}

		.sliding-overlay h2 {
			font-family: 'Playfair Display', Georgia, serif;
			font-style: italic;
			font-size: 2.2rem;
			font-weight: 600;
			margin-bottom: 16px;
			color: var(--cream-100);
		}

		.sliding-overlay p {
			color: rgba(247, 242, 233, 0.8);
			font-size: 1rem;
			margin-bottom: 30px;
			max-width: 320px;
		}

		.overlay-btn {
			padding: 14px 32px;
			border-radius: 999px;
			border: 2px solid var(--accent);
			background: transparent;
			color: var(--cream-100);
			font-weight: 600;
			font-size: 0.95rem;
			cursor: pointer;
			transition: all 0.3s ease;
		}

		.overlay-btn:hover {
			background: var(--accent);
			color: var(--green-900);
			transform: scale(1.05);
		}

		/* Form Container */
		.form-container {
			width: 100%;
			max-width: 380px;
			padding: 25px;
			position: relative;
		}

		@media (min-width: 768px) {
			.form-container {
				padding: 35px;
			}
		}

		@media (min-width: 992px) {
			.form-container {
				padding: 40px;
			}
		}

		.form-wrapper {
			position: relative;
			width: 100%;
			min-height: 560px;
		}

		/* Login Form */
		.login-form,
		.signup-form {
			width: 100%;
			transition: opacity 0.45s cubic-bezier(0.68, -0.15, 0.32, 1.15), transform 0.45s cubic-bezier(0.68, -0.15, 0.32, 1.15);
		}

		.login-form {
			opacity: 1;
			transform: translateX(0);
			visibility: visible;
			position: relative;
		}

		.signup-form {
			position: absolute;
			top: 0;
			left: 0;
			opacity: 0;
			transform: translateX(50px);
			pointer-events: none;
			visibility: hidden;
		}

		.auth-container.signup-mode .login-form {
			opacity: 0;
			transform: translateX(-50px);
			pointer-events: none;
			visibility: hidden;
			position: absolute;
			top: 0;
			left: 0;
		}

		.auth-container.signup-mode .signup-form {
			opacity: 1;
			transform: translateX(0);
			pointer-events: auto;
			position: relative;
			visibility: visible;
		}

		.form-header {
			margin-bottom: 30px;
		}

		.form-header h2 {
			font-family: 'Playfair Display', Georgia, serif;
			font-size: 2rem;
			font-weight: 700;
			color: var(--green-900);
			margin-bottom: 8px;
		}

		.form-header p {
			color: #5a6d6d;
			font-size: 0.95rem;
		}

		.form-group {
			margin-bottom: 20px;
		}

		.form-group label {
			display: block;
			font-size: 0.85rem;
			font-weight: 600;
			color: var(--green-900);
			margin-bottom: 8px;
		}

		.form-group input {
			width: 100%;
			padding: 12px 14px;
			border-radius: 12px;
			border: 2px solid rgba(15, 27, 27, 0.1);
			background: #fff;
			color: var(--green-900);
			font-size: 0.95rem;
			transition: all 0.3s ease;
		}

		@media (min-width: 768px) {
			.form-group input {
				padding: 14px 18px;
				font-size: 1rem;
			}
		}

		.form-group input:focus {
			outline: none;
			border-color: var(--accent);
			box-shadow: 0 0 0 4px rgba(202, 164, 110, 0.15);
		}

		.form-group input::placeholder {
			color: #9aa5a5;
		}

		.form-options {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 25px;
			font-size: 0.85rem;
		}

		.remember-me {
			display: flex;
			align-items: center;
			gap: 8px;
			color: #5a6d6d;
			cursor: pointer;
		}

		.remember-me input[type="checkbox"] {
			width: 18px;
			height: 18px;
			accent-color: var(--accent);
		}

		.forgot-link {
			color: var(--accent);
			font-weight: 500;
			transition: color 0.3s ease;
		}

		.forgot-link:hover {
			color: #b8956a;
		}

		.btn {
			width: 100%;
			padding: 16px 24px;
			border-radius: 12px;
			font-weight: 600;
			font-size: 1rem;
			border: none;
			cursor: pointer;
			transition: all 0.4s ease;
			position: relative;
			overflow: hidden;
		}

		.btn-primary {
			background: linear-gradient(135deg, var(--green-900) 0%, #1a3030 100%);
			color: var(--cream-100);
		}

		.btn-primary:hover {
			transform: translateY(-3px);
			box-shadow: 0 12px 30px rgba(15, 27, 27, 0.3);
		}

		.btn-primary::before {
			content: '';
			position: absolute;
			top: 0;
			left: -100%;
			width: 100%;
			height: 100%;
			background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
			transition: left 0.5s ease;
		}

		.btn-primary:hover::before {
			left: 100%;
		}

		.switch-text {
			text-align: center;
			margin-top: 25px;
			color: #5a6d6d;
			font-size: 0.9rem;
		}

		.switch-text a {
			color: var(--accent);
			font-weight: 600;
			cursor: pointer;
			transition: color 0.3s ease;
		}

		.switch-text a:hover {
			color: #b8956a;
		}

		/* Role Toggle */
		.role-toggle {
			display: flex;
			gap: 10px;
			margin-bottom: 25px;
			background: rgba(15, 27, 27, 0.05);
			padding: 6px;
			border-radius: 14px;
		}

		.role-btn {
			flex: 1;
			padding: 12px 20px;
			border-radius: 10px;
			border: none;
			background: transparent;
			color: #5a6d6d;
			font-size: 0.9rem;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.3s ease;
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
		}

		.role-btn svg {
			width: 18px;
			height: 18px;
			stroke: currentColor;
			fill: none;
			stroke-width: 2;
		}

		.role-btn.active {
			background: linear-gradient(135deg, var(--green-900) 0%, #1a3030 100%);
			color: var(--cream-100);
			box-shadow: 0 4px 15px rgba(15, 27, 27, 0.2);
		}

		.role-btn:hover:not(.active) {
			background: rgba(15, 27, 27, 0.08);
		}

		/* Form Row for side-by-side fields */
		.form-row {
			display: grid;
			grid-template-columns: 1fr;
			gap: 12px;
		}

		@media (min-width: 768px) {
			.form-row {
				grid-template-columns: 1fr 1fr;
			}
		}

		/* File Upload */
		.file-upload {
			position: relative;
			border: 2px dashed rgba(15, 27, 27, 0.2);
			border-radius: 12px;
			padding: 20px;
			text-align: center;
			cursor: pointer;
			transition: all 0.3s ease;
			background: rgba(255, 255, 255, 0.5);
		}

		.file-upload:hover {
			border-color: var(--accent);
			background: rgba(202, 164, 110, 0.05);
		}

		.file-upload input {
			position: absolute;
			inset: 0;
			opacity: 0;
			cursor: pointer;
		}

		.file-upload-icon {
			width: 40px;
			height: 40px;
			margin: 0 auto 10px;
			background: rgba(15, 27, 27, 0.08);
			border-radius: 10px;
			display: grid;
			place-items: center;
		}

		.file-upload-icon svg {
			width: 20px;
			height: 20px;
			stroke: var(--accent);
			fill: none;
			stroke-width: 2;
		}

		.file-upload p {
			font-size: 0.85rem;
			color: #5a6d6d;
			margin: 0;
		}

		.file-upload p span {
			color: var(--accent);
			font-weight: 600;
		}

		.file-upload-hint {
			font-size: 0.75rem;
			color: #9aa5a5;
			margin-top: 6px;
		}

		/* Profile Image Upload */
		.profile-upload {
			display: flex;
			align-items: center;
			gap: 15px;
		}

		.profile-preview {
			width: 70px;
			height: 70px;
			border-radius: 50%;
			background: linear-gradient(135deg, rgba(15, 27, 27, 0.1), rgba(15, 27, 27, 0.05));
			display: grid;
			place-items: center;
			overflow: hidden;
			border: 3px solid rgba(15, 27, 27, 0.1);
			flex-shrink: 0;
		}

		.profile-preview svg {
			width: 28px;
			height: 28px;
			stroke: #9aa5a5;
			fill: none;
			stroke-width: 1.5;
		}

		.profile-preview img {
			width: 100%;
			height: 100%;
			object-fit: cover;
		}

		.profile-upload-btn {
			flex: 1;
		}

		.profile-upload-btn label {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 10px 18px;
			background: rgba(15, 27, 27, 0.08);
			border-radius: 10px;
			font-size: 0.85rem;
			font-weight: 500;
			color: var(--green-900);
			cursor: pointer;
			transition: all 0.3s ease;
		}

		.profile-upload-btn label:hover {
			background: rgba(202, 164, 110, 0.15);
		}

		.profile-upload-btn label svg {
			width: 16px;
			height: 16px;
			stroke: currentColor;
			fill: none;
			stroke-width: 2;
		}

		.profile-upload-btn input {
			display: none;
		}

		.profile-upload-btn span {
			display: block;
			font-size: 0.75rem;
			color: #9aa5a5;
			margin-top: 6px;
		}

		/* Verification Section */
		.verification-section {
			margin-top: 5px;
			padding-top: 20px;
			border-top: 1px solid rgba(15, 27, 27, 0.1);
		}

		.verification-header {
			display: flex;
			align-items: center;
			gap: 10px;
			margin-bottom: 15px;
		}

		.verification-header svg {
			width: 20px;
			height: 20px;
			stroke: var(--accent);
			fill: none;
			stroke-width: 2;
		}

		.verification-header h4 {
			font-size: 0.95rem;
			font-weight: 600;
			color: var(--green-900);
			margin: 0;
		}

		.verification-header span {
			font-size: 0.75rem;
			color: #9aa5a5;
			margin-left: auto;
		}

		.upload-item {
			margin-bottom: 15px;
		}

		.upload-item:last-child {
			margin-bottom: 0;
		}

		.upload-label {
			display: flex;
			align-items: center;
			gap: 6px;
			font-size: 0.85rem;
			font-weight: 600;
			color: var(--green-900);
			margin-bottom: 8px;
		}

		.upload-label .optional {
			font-size: 0.75rem;
			color: #9aa5a5;
			font-weight: 400;
		}

		.upload-label .required {
			color: #e74c3c;
		}

		/* Conditional Fields */
		.buyer-fields,
		.seller-fields {
			display: none;
		}

		.buyer-fields.active,
		.seller-fields.active {
			display: block;
		}

		/* Scrollable form for signup */
		.signup-form-inner {
			max-height: 400px;
			overflow-y: auto;
			padding-right: 5px;
			margin-right: -5px;
		}

		@media (min-width: 768px) {
			.signup-form-inner {
				max-height: 500px;
			}
		}

		@media (min-width: 992px) {
			.signup-form-inner {
				max-height: 500px;
			}
		}

		.signup-form-inner::-webkit-scrollbar {
			width: 4px;
		}

		.signup-form-inner::-webkit-scrollbar-track {
			background: rgba(15, 27, 27, 0.05);
			border-radius: 4px;
		}

		.signup-form-inner::-webkit-scrollbar-thumb {
			background: rgba(15, 27, 27, 0.2);
			border-radius: 4px;
		}

		.signup-form-inner::-webkit-scrollbar-thumb:hover {
			background: rgba(15, 27, 27, 0.3);
		}

		/* Mobile Left Overlay (for when in signup mode) */
		.mobile-overlay {
			position: absolute;
			top: 0;
			right: 0;
			width: 100%;
			height: 100%;
			background: 
				linear-gradient(135deg, rgba(12, 26, 27, 0.9) 0%, rgba(20, 49, 44, 0.85) 100%),
				url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80');
			background-size: cover;
			background-position: center;
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			padding: 50px;
			text-align: center;
			transform: translateX(-100%);
			transition: transform 0.7s cubic-bezier(0.68, -0.15, 0.32, 1.15);
			z-index: 10;
		}

		.mobile-overlay::before {
			content: '';
			position: absolute;
			inset: 0;
			backdrop-filter: blur(10px);
			z-index: -1;
		}

		.info-panel .mobile-overlay {
			display: none;
		}

		.auth-container.signup-mode .info-panel .mobile-overlay {
			display: flex;
			transform: translateX(0);
		}

		/* Responsive */
		@media (max-width: 991.98px) {
			.sliding-overlay,
			.mobile-overlay {
				display: none !important;
			}

			.login-form,
			.signup-form {
				position: relative !important;
				opacity: 1 !important;
				transform: none !important;
				pointer-events: auto !important;
				visibility: visible !important;
			}

			.signup-form {
				display: none;
			}

			.auth-container.signup-mode .login-form {
				display: none;
			}

			.auth-container.signup-mode .signup-form {
				display: block;
			}

			.form-header h2 {
				font-size: 1.5rem;
			}

			.signup-form-inner {
				max-height: 500px;
				overflow-y: auto;
			}
		}

		@media (min-width: 992px) {
			.mobile-overlay {
				display: none !important;
			}
		}

		.swal2-popup.landly-swal {
			background: var(--green-900);
			color: var(--cream-100);
			border: 1px solid rgba(202, 164, 110, 0.35);
			border-radius: 18px;
			box-shadow: 0 20px 45px rgba(5, 18, 18, 0.45);
		}

		.swal2-popup.landly-swal .swal2-title,
		.swal2-popup.landly-swal .swal2-html-container {
			color: var(--cream-100);
		}

		.swal2-popup.landly-swal .swal2-loader {
			border-color: var(--accent) transparent var(--accent) transparent;
		}

		.swal2-popup.landly-swal .swal2-confirm {
			background: linear-gradient(135deg, var(--green-700) 0%, var(--green-800) 100%);
			color: var(--cream-100);
			border-radius: 10px;
			box-shadow: 0 8px 20px rgba(15, 27, 27, 0.25);
		}

		.swal2-popup.landly-swal .swal2-confirm:focus {
			box-shadow: 0 0 0 3px var(--glow);
		}

		@keyframes landlyFadeInUp {
			from {
				opacity: 0;
				transform: translateY(16px) scale(0.98);
			}
			to {
				opacity: 1;
				transform: translateY(0) scale(1);
			}
		}

		@keyframes landlyFadeOutDown {
			from {
				opacity: 1;
				transform: translateY(0) scale(1);
			}
			to {
				opacity: 0;
				transform: translateY(12px) scale(0.98);
			}
		}

		.landly-swal-show {
			animation: landlyFadeInUp 0.28s ease-out;
		}

		.landly-swal-hide {
			animation: landlyFadeOutDown 0.2s ease-in;
		}

		/* Bootstrap Override - Remove unwanted margins on small screens */
		@media (max-width: 767.98px) {
			.form-group {
				margin-bottom: 15px;
			}

			.role-toggle {
				margin-bottom: 20px;
			}

			.btn {
				padding: 14px 20px;
				font-size: 0.95rem;
			}
		}
		/* === LANDLY LIGHT & EMERALD THEME OVERRIDE === */
		body {
			background:
				linear-gradient(135deg, rgba(13, 35, 25, 0.86) 0%, rgba(17, 24, 39, 0.88) 100%),
				url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat fixed !important;
			color: #111827 !important;
		}

		body.is-modal-embed {
			background: transparent !important;
			padding: 0 !important;
			margin: 0 !important;
			height: 100vh !important;
			overflow: hidden !important;
		}

		body.is-modal-embed .auth-container {
			width: 100% !important;
			max-width: 100% !important;
			height: 100vh !important;
			min-height: 100vh !important;
			border: none !important;
			border-radius: 24px !important;
			box-shadow: none !important;
		}

		body.is-modal-embed #toolbarContainer {
			display: none !important;
		}

		.auth-container {
			background: #ffffff !important;
			border: 1px solid #e5e7eb;
			border-radius: 24px !important;
			box-shadow: 0 24px 60px rgba(17, 24, 39, 0.1) !important;
		}

		.info-panel {
			background:
				linear-gradient(135deg, rgba(19, 78, 53, 0.88) 0%, rgba(24, 106, 72, 0.78) 100%),
				url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80') !important;
			background-size: cover !important;
			background-position: center !important;
		}

		.info-panel h1,
		.info-panel h2 {
			font-family: "Inter", system-ui, sans-serif !important;
			font-style: normal !important;
			font-weight: 800 !important;
			letter-spacing: -0.025em;
			color: #ffffff !important;
		}

		.info-panel p,
		.info-panel .tagline,
		.info-panel .feature-item {
			color: rgba(255, 255, 255, 0.9) !important;
		}

		.auth-brand-wrap {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			font-weight: 800;
			font-size: 1.45rem;
			color: #ffffff;
			letter-spacing: -0.02em;
			margin-bottom: 18px;
		}

		.auth-brand-svg {
			width: 32px;
			height: 32px;
			flex-shrink: 0;
		}

		.back-home-btn,
		.back-link {
			border-color: rgba(255, 255, 255, 0.4) !important;
			background: rgba(255, 255, 255, 0.12) !important;
			color: #ffffff !important;
		}

		.back-home-btn:hover,
		.back-link:hover {
			background: rgba(255, 255, 255, 0.22) !important;
		}

		.form-panel {
			background: #ffffff !important;
			color: #111827 !important;
		}

		.form-header h2,
		.form-panel h2 {
			font-family: "Inter", system-ui, sans-serif !important;
			font-style: normal !important;
			font-weight: 800 !important;
			color: #111827 !important;
		}

		.form-header p,
		.form-panel p,
		.switch-text {
			color: #6b7280 !important;
		}

		.form-group label,
		.form-label {
			color: #374151 !important;
			font-weight: 600 !important;
		}

		.form-group input,
		.form-group select,
		.form-control,
		.form-select {
			background: #f9fafb !important;
			border: 1px solid #d1d5db !important;
			color: #111827 !important;
			border-radius: 10px !important;
		}

		.form-group input:focus,
		.form-group select:focus,
		.form-control:focus,
		.form-select:focus {
			background: #ffffff !important;
			border-color: #186a48 !important;
			box-shadow: 0 0 0 3px rgba(24, 106, 72, 0.14) !important;
		}

		.submit-btn,
		.btn-auth,
		.btn-primary {
			background: #186a48 !important;
			color: #ffffff !important;
			border-color: #186a48 !important;
			border-radius: 10px !important;
			font-weight: 600 !important;
		}

		.submit-btn:hover,
		.btn-auth:hover,
		.btn-primary:hover {
			background: #134e35 !important;
		}

		.role-btn.active,
		.role-tab.active {
			background: #186a48 !important;
			color: #ffffff !important;
			border-color: #186a48 !important;
		}

		.switch-link,
		.switch-text a {
			color: #186a48 !important;
			font-weight: 600 !important;
		}

		/* === SLIDING OVERLAY & COMPACT UNIFIED SIGNUP === */
		.sliding-overlay {
			background:
				linear-gradient(135deg, rgba(19, 78, 53, 0.94) 0%, rgba(24, 106, 72, 0.88) 100%),
				url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat !important;
			overflow: hidden !important;
		}

		.sliding-overlay h2 {
			font-family: "Inter", system-ui, sans-serif !important;
			font-style: normal !important;
			font-weight: 800 !important;
			color: #ffffff !important;
			letter-spacing: -0.025em;
		}

		.sliding-overlay p {
			color: rgba(255, 255, 255, 0.88) !important;
		}

		.sliding-overlay .overlay-btn {
			background: #ffffff !important;
			color: #134e35 !important;
			border: 2px solid #ffffff !important;
			font-weight: 700 !important;
			border-radius: 999px !important;
			padding: 11px 28px !important;
		}

		.sliding-overlay .overlay-btn:hover {
			background: #e7f3ec !important;
		}

		.signup-form {
			padding: 0 !important;
			justify-content: center !important;
			overflow: visible !important;
		}

		.auth-container.signup-mode .form-panel {
			padding: 0 !important;
			align-items: flex-start !important;
			justify-content: center !important;
			overflow-y: auto !important;
			max-height: 100% !important;
			scrollbar-width: thin;
			scrollbar-color: #cbd5e1 transparent;
		}

		.auth-container.signup-mode .form-container {
			max-width: 490px !important;
			width: 100% !important;
			padding: 26px 32px 28px !important;
			margin: auto 0 !important;
		}

		.auth-container.signup-mode .form-wrapper {
			min-height: 0 !important;
		}

		.signup-form .form-header {
			margin-bottom: 14px !important;
		}

		.signup-form .form-header h2 {
			font-size: 1.5rem !important;
			margin-bottom: 4px !important;
		}

		.signup-form .form-group {
			margin-bottom: 10px !important;
		}

		.signup-form .form-group label {
			font-size: 0.78rem !important;
			margin-bottom: 4px !important;
		}

		.signup-form .form-group input,
		.signup-form .form-group select {
			padding: 9px 12px !important;
			font-size: 0.85rem !important;
		}

		.signup-form .form-row {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}

		.signup-form-inner {
			overflow: visible !important;
			max-height: none !important;
			padding-right: 0 !important;
		}

		.seller-only-requirements {
			display: none;
			margin-top: 4px;
			padding: 10px 12px;
			border-radius: 10px;
			background: #f3f9f5;
			border: 1px solid #b7dcc6;
		}

		.seller-only-requirements.is-visible {
			display: block;
		}

		.seller-req-title {
			font-size: 0.76rem;
			font-weight: 700;
			color: #134e35;
			margin-bottom: 6px;
			text-transform: uppercase;
			letter-spacing: 0.04em;
		}

		/* === MOCKUP-MATCHED LEFT OVERLAY & DROPZONE SIGNUP === */
		.sliding-overlay {
			align-items: flex-start !important;
			text-align: left !important;
			justify-content: space-between !important;
			padding: 44px 42px !important;
		}

		.overlay-top-brand {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			font-weight: 800;
			font-size: 1.25rem;
			color: #ffffff;
		}

		.overlay-mid h2 {
			font-size: 2rem !important;
			line-height: 1.18 !important;
			margin-bottom: 12px !important;
		}

		.overlay-mid p {
			font-size: 0.92rem !important;
			line-height: 1.55 !important;
			margin-bottom: 22px !important;
		}

		.overlay-checks {
			display: flex;
			flex-direction: column;
			gap: 11px;
		}

		.overlay-check-item {
			display: flex;
			align-items: center;
			gap: 10px;
			font-size: 0.88rem;
			color: rgba(255, 255, 255, 0.94);
			font-weight: 500;
		}

		.overlay-check-item svg {
			width: 18px;
			height: 18px;
			stroke: #95d5b2;
			fill: none;
			stroke-width: 2;
			flex-shrink: 0;
		}

		.overlay-bottom {
			width: 100%;
			padding-top: 18px;
			border-top: 1px solid rgba(255, 255, 255, 0.18);
		}

		.overlay-bottom span {
			display: block;
			font-size: 0.84rem;
			color: rgba(255, 255, 255, 0.85);
			margin-bottom: 10px;
		}

		.sliding-overlay .overlay-btn {
			background: rgba(255, 255, 255, 0.08) !important;
			color: #ffffff !important;
			border: 1.5px solid rgba(255, 255, 255, 0.45) !important;
			border-radius: 9px !important;
			padding: 8px 20px !important;
			font-size: 0.86rem !important;
			font-weight: 600 !important;
		}

		.sliding-overlay .overlay-btn:hover {
			background: #ffffff !important;
			color: #134e35 !important;
		}

		/* Segmented Role Switcher */
		.role-pill-switcher {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 6px;
			padding: 4px;
			background: #f3f4f6;
			border: 1px solid #e5e7eb;
			border-radius: 10px;
			margin-bottom: 12px;
		}

		.role-pill-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			padding: 8px 10px;
			border-radius: 8px;
			border: none;
			background: transparent;
			color: #374151;
			font-size: 0.8rem;
			font-weight: 700;
			cursor: pointer;
			white-space: nowrap;
			transition: all 0.18s ease;
		}

		.role-pill-btn .role-pill-sub {
			font-size: 0.7rem;
			font-weight: 500;
			padding: 2px 7px;
			border-radius: 999px;
			background: #e5e7eb;
			color: #4b5563;
		}

		.role-pill-btn.active {
			background: #186a48;
			color: #ffffff;
			box-shadow: 0 2px 6px rgba(19, 78, 53, 0.25);
		}

		.role-pill-btn.active .role-pill-sub {
			background: rgba(0, 0, 0, 0.22);
			color: #e7f3ec;
		}

		/* Phone Prefix + Password Eye */
		.phone-prefix-wrap {
			display: flex;
			align-items: center;
			background: #f9fafb;
			border: 1px solid #d1d5db;
			border-radius: 10px;
			overflow: hidden;
		}

		.phone-prefix-wrap:focus-within {
			border-color: #186a48;
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(24, 106, 72, 0.14);
		}

		.phone-prefix {
			padding: 9px 10px;
			background: #f3f4f6;
			border-right: 1px solid #d1d5db;
			font-size: 0.84rem;
			font-weight: 600;
			color: #374151;
		}

		.phone-prefix-wrap input {
			border: none !important;
			background: transparent !important;
			box-shadow: none !important;
			flex: 1;
			min-width: 0;
		}

		.password-wrap {
			position: relative;
		}

		.password-wrap input {
			padding-right: 38px !important;
		}

		.password-eye-btn {
			position: absolute;
			right: 10px;
			top: 50%;
			transform: translateY(-50%);
			background: transparent;
			border: none;
			color: #6b7280;
			cursor: pointer;
			padding: 4px;
			display: inline-flex;
		}

		.field-hint {
			font-size: 0.72rem;
			color: #6b7280;
			margin-top: 3px;
		}

		/* Dashed Upload Dropzones */
		.dropzone-card {
			position: relative;
			border: 1.5px dashed #d1d5db;
			border-radius: 10px;
			background: #fafafa;
			padding: 12px 10px;
			text-align: center;
			cursor: pointer;
			transition: border-color 0.2s ease, background 0.2s ease;
		}

		.dropzone-card:hover,
		.dropzone-card.has-file {
			border-color: #186a48;
			background: #f3f9f5;
		}

		.dropzone-card input[type="file"] {
			position: absolute;
			inset: 0;
			opacity: 0;
			cursor: pointer;
			width: 100%;
			height: 100%;
		}

		.dropzone-icon {
			width: 24px;
			height: 24px;
			margin: 0 auto 4px;
			color: #4b5563;
		}

		.dropzone-label {
			font-size: 0.76rem;
			font-weight: 600;
			color: #111827;
		}

		.dropzone-label span {
			color: #186a48;
		}

		.dropzone-sub {
			font-size: 0.68rem;
			color: #6b7280;
			margin-top: 2px;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
	</style>
</head>
<body>
	<div class="auth-container" id="authContainer">
		<!-- Left Panel - Info -->
		<div class="info-panel">
			<div class="brand">
				<div class="auth-brand-wrap">
					<svg class="auth-brand-svg" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4H13V25H30V32H6V4Z" fill="#FFFFFF"/><path d="M15 4H21V18H30V23H15V4Z" fill="#95D5B2"/></svg>
					<span>Landly</span>
				</div>
			</div>
			<h1>Secure your place in the premium land marketplace.</h1>
			<p class="tagline">Join verified buyers and sellers to access exclusive land deals, advanced mapping tools, and secure transactions.</p>
			
			<div class="features-list">
				<div class="feature-item">
					<svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
					<span>Verified ownership & secure escrow</span>
				</div>
				<div class="feature-item">
					<svg viewBox="0 0 24 24"><path d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
					<span>Advanced satellite mapping & zoning data</span>
				</div>
				<div class="feature-item">
					<svg viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
					<span>Off-market premium listings access</span>
				</div>
			</div>

			<a class="back-link" href="<?= base_url('/') ?>">
				<svg viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
				Back to home
			</a>
		</div>

		<!-- Sliding Overlay (moves from right half to left half in signup mode) -->
		<div class="sliding-overlay">
			<div class="overlay-top-brand">
				<svg class="auth-brand-svg" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 4H13V25H30V32H6V4Z" fill="#FFFFFF"/><path d="M15 4H21V18H30V23H15V4Z" fill="#95D5B2"/></svg>
				<span>Landly</span>
			</div>

			<div class="overlay-mid">
				<h2>Join the Nasugbu Land Marketplace</h2>
				<p>Your trusted platform for verified agricultural, residential, and coastal properties in Batangas.</p>
				<div class="overlay-checks">
					<div class="overlay-check-item">
						<svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
						<span>Verified Land Titles &amp; Mapping</span>
					</div>
					<div class="overlay-check-item">
						<svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
						<span>Direct Buyer-Seller Transactions</span>
					</div>
					<div class="overlay-check-item">
						<svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
						<span>Secure Document Vault &amp; KYC</span>
					</div>
				</div>
			</div>

			<div class="overlay-bottom">
				<span>Already have an account?</span>
				<button class="overlay-btn" id="switchToLogin" type="button">Sign In</button>
			</div>
		</div>

		<!-- Right Panel - Forms -->
		<div class="form-panel">
			<div class="form-container">
				<div class="form-wrapper">
					<!-- Login Form -->
					<div class="login-form">
						<div class="form-header">
							<h2>Welcome back</h2>
							<p>Enter your credentials to access your account</p>
						</div>
					<form id="loginForm" action="<?= base_url('auth/login') ?>" method="post">
						<?= csrf_field() ?>

						<div class="form-group">
							<label for="login-email">Email address</label>
							<input id="login-email" name="email" type="email" placeholder="you@example.com" required />
						</div>

						<div class="form-group">
							<label for="login-password">Password</label>
							<input id="login-password" name="password" type="password" placeholder="Enter your password" required />
						</div>

						

						<button class="btn btn-primary" type="submit">Sign In</button>
					</form>			
						<p class="switch-text">Don't have an account? <a id="showSignup">Create one</a></p>
					</div>

					<!-- Signup Form -->
					<div class="signup-form">
						<div class="form-header">
							<h2>Create account</h2>
							<p>Join the Nasugbu land marketplace</p>
						</div>

						<div class="role-pill-switcher">
							<button type="button" class="role-pill-btn active" data-role="buyer" id="buyerPillBtn">
								Buyer <span class="role-pill-sub">Browse &amp; Inquire</span>
							</button>
							<button type="button" class="role-pill-btn" data-role="seller" id="sellerPillBtn">
								Seller <span class="role-pill-sub">List &amp; Verify Land</span>
							</button>
						</div>

						<div class="signup-form-inner">
						<form id="signupForm" action="<?= base_url('auth/signup/buyer') ?>" method="post" enctype="multipart/form-data">
							<?= csrf_field() ?>
							<input type="hidden" name="role" id="selectedRole" value="buyer" />

							<div class="form-row">
								<div class="form-group">
									<label for="signup-firstname">First Name <span style="color:#e74c3c">*</span></label>
									<input id="signup-firstname" name="first_name" type="text" placeholder="Juan" required />
								</div>
								<div class="form-group">
									<label for="signup-lastname">Last Name <span style="color:#e74c3c">*</span></label>
									<input id="signup-lastname" name="last_name" type="text" placeholder="Dela Cruz" required />
								</div>
							</div>

							<div class="form-row">
								<div class="form-group">
									<label for="signup-email">Email Address <span style="color:#e74c3c">*</span></label>
									<input id="signup-email" name="email" type="email" placeholder="juan.delacruz@example.com" required />
								</div>
								<div class="form-group">
									<label for="signup-phone">Phone Number <span style="color:#e74c3c">*</span></label>
									<div class="phone-prefix-wrap">
										<span class="phone-prefix">+63</span>
										<input id="signup-phone" name="phone" type="tel" placeholder="917 123 4567" required />
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="signup-password">Password <span style="color:#e74c3c">*</span></label>
								<div class="password-wrap">
									<input id="signup-password" name="password" type="password" placeholder="At least 8 characters" required />
									<button type="button" class="password-eye-btn" id="toggleSignupPassword" aria-label="Toggle password visibility">
										<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
									</button>
								</div>
								<div class="field-hint">At least 8 characters</div>
							</div>

							<div class="form-row">
								<div class="form-group">
									<label>Valid Government ID <span style="color:#e74c3c">*</span></label>
									<div class="dropzone-card" id="validIdDropzone">
										<input id="signup-valid-id" name="valid_id" type="file" accept="image/*,.pdf" required />
										<svg class="dropzone-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
										<div class="dropzone-label">Drag &amp; drop or <span>browse file</span></div>
										<div class="dropzone-sub" id="validIdFileLabel">PDF, JPG, PNG up to 5MB</div>
									</div>
								</div>
								<div class="form-group">
									<label>Profile Photo (Optional)</label>
									<div class="dropzone-card" id="profilePhotoDropzone">
										<input id="signup-profile-img" name="profile_image" type="file" accept="image/*" />
										<svg class="dropzone-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
										<div class="dropzone-label">Upload profile photo</div>
										<div class="dropzone-sub" id="profileFileLabel">JPG, PNG up to 5MB</div>
									</div>
								</div>
							</div>

							<!-- Extra Seller Requirement (only shown when Seller is selected) -->
							<div class="seller-only-requirements" id="sellerOnlyRequirements">
								<div class="seller-req-title">Seller Verification Requirement</div>
								<div class="form-group" style="margin-bottom:0 !important;">
									<div class="dropzone-card" id="sellerSelfieDropzone" style="padding:8px 10px;">
										<input id="seller-selfie" name="selfie_with_id" type="file" accept="image/*,.pdf" disabled />
										<div class="dropzone-label">Selfie With Valid ID <span style="color:#e74c3c">*</span> — <span>browse file</span></div>
										<div class="dropzone-sub" id="selfieFileLabel">Clear photo holding your government ID</div>
									</div>
								</div>
							</div>

							<button class="btn btn-primary" id="signupSubmitBtn" type="submit" style="margin-top: 8px;">Create Buyer Account</button>
						</form>
						</div>

						<p class="switch-text" style="margin-top:8px;">Already have an account? <a id="showLogin">Sign in</a></p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		const authContainer = document.getElementById('authContainer');
		const showSignup = document.getElementById('showSignup');
		const showLogin = document.getElementById('showLogin');
		const switchToLogin = document.getElementById('switchToLogin');

		// Role pill switcher elements
		const buyerPillBtn = document.getElementById('buyerPillBtn');
		const sellerPillBtn = document.getElementById('sellerPillBtn');
		const sellerOnlyRequirements = document.getElementById('sellerOnlyRequirements');
		const sellerSelfieInput = document.getElementById('seller-selfie');
		const signupSubmitBtn = document.getElementById('signupSubmitBtn');
		const selectedRole = document.getElementById('selectedRole');
		const signupForm = document.getElementById('signupForm');
		const loginForm = document.getElementById('loginForm');

		function setAuthMode(mode) {
			if (!authContainer) {
				return;
			}

			authContainer.classList.toggle('signup-mode', mode === 'signup');
		}

		function setRole(role) {
			if (!selectedRole || !signupForm) {
				return;
			}

			const isSeller = role === 'seller';
			selectedRole.value = isSeller ? 'seller' : 'buyer';
			buyerPillBtn?.classList.toggle('active', !isSeller);
			sellerPillBtn?.classList.toggle('active', isSeller);
			signupForm.action = isSeller ? '<?= base_url('auth/signup/seller') ?>' : '<?= base_url('auth/signup/buyer') ?>';

			if (sellerOnlyRequirements) {
				sellerOnlyRequirements.classList.toggle('is-visible', isSeller);
			}
			if (sellerSelfieInput) {
				sellerSelfieInput.disabled = !isSeller;
				sellerSelfieInput.required = isSeller;
			}
			if (signupSubmitBtn) {
				signupSubmitBtn.textContent = isSeller ? 'Create Seller Account' : 'Create Buyer Account';
			}
		}

		buyerPillBtn?.addEventListener('click', () => setRole('buyer'));
		sellerPillBtn?.addEventListener('click', () => setRole('seller'));

		// Password visibility toggle
		const toggleSignupPwBtn = document.getElementById('toggleSignupPassword');
		const signupPwInput = document.getElementById('signup-password');
		toggleSignupPwBtn?.addEventListener('click', () => {
			if (!signupPwInput) return;
			signupPwInput.type = signupPwInput.type === 'password' ? 'text' : 'password';
		});

		// Dropzone filename indicators
		function bindDropzoneLabel(inputId, zoneId, labelId) {
			const input = document.getElementById(inputId);
			const zone = document.getElementById(zoneId);
			const label = document.getElementById(labelId);
			input?.addEventListener('change', () => {
				const file = input.files && input.files[0];
				if (file) {
					zone?.classList.add('has-file');
					if (label) label.textContent = file.name;
				}
			});
		}
		bindDropzoneLabel('signup-valid-id', 'validIdDropzone', 'validIdFileLabel');
		bindDropzoneLabel('signup-profile-img', 'profilePhotoDropzone', 'profileFileLabel');
		bindDropzoneLabel('seller-selfie', 'sellerSelfieDropzone', 'selfieFileLabel');

		// Check URL for signup mode and modal embed parameters
		const urlParams = new URLSearchParams(window.location.search);
		if (urlParams.get('modal') === '1') {
			document.body.classList.add('is-modal-embed');
		}
		setAuthMode(urlParams.get('mode') === 'signup' ? 'signup' : 'login');
		setRole(selectedRole ? selectedRole.value : 'buyer');

		if (showSignup) {
			showSignup.addEventListener('click', () => setAuthMode('signup'));
		}

		if (showLogin) {
			showLogin.addEventListener('click', () => setAuthMode('login'));
		}

		if (switchToLogin) {
			switchToLogin.addEventListener('click', () => setAuthMode('login'));
		}

		// Role toggle functionality
		if (buyerRoleBtn) {
			buyerRoleBtn.addEventListener('click', () => setRole('buyer'));
		}

		if (sellerRoleBtn) {
			sellerRoleBtn.addEventListener('click', () => setRole('seller'));
		}

		// Profile image preview
		function setupImagePreview(inputId, previewId) {
			const input = document.getElementById(inputId);
			const preview = document.getElementById(previewId);

			if (input && preview) {
				input.addEventListener('change', function(e) {
					const file = e.target.files[0];
					if (file) {
						const reader = new FileReader();
						reader.onload = function(e) {
							preview.innerHTML = `<img src="${e.target.result}" alt="Profile">`;
						}
						reader.readAsDataURL(file);
					}
				});
			}
		}

		setupImagePreview('buyer-profile-img', 'buyerProfilePreview');
		setupImagePreview('seller-profile-img', 'sellerProfilePreview');

		// File upload visual feedback
		function setupFileUpload(uploadId, inputId) {
			const uploadArea = document.getElementById(uploadId);
			const input = document.getElementById(inputId);

			if (uploadArea && input) {
				input.addEventListener('change', function(e) {
					const file = e.target.files[0];
					if (file) {
						const fileName = file.name.length > 25 ? file.name.substring(0, 22) + '...' : file.name;
						const pElement = uploadArea.querySelector('p:not(.file-upload-hint)');
						if (pElement) {
							pElement.innerHTML = `<span style="color: var(--accent);">✓</span> ${fileName}`;
						}
						uploadArea.style.borderColor = 'var(--accent)';
						uploadArea.style.background = 'rgba(202, 164, 110, 0.08)';
					}
				});

				// Drag and drop
				uploadArea.addEventListener('dragover', (e) => {
					e.preventDefault();
					uploadArea.style.borderColor = 'var(--accent)';
					uploadArea.style.background = 'rgba(202, 164, 110, 0.1)';
				});

				uploadArea.addEventListener('dragleave', (e) => {
					e.preventDefault();
					uploadArea.style.borderColor = '';
					uploadArea.style.background = '';
				});

				uploadArea.addEventListener('drop', (e) => {
					e.preventDefault();
					const files = e.dataTransfer.files;
					if (files.length) {
						input.files = files;
						input.dispatchEvent(new Event('change'));
					}
				});
			}
		}

		setupFileUpload('buyerValidIdUpload', 'buyer-valid-id');
		setupFileUpload('validIdUpload', 'seller-valid-id');
		setupFileUpload('selfieUpload', 'seller-selfie');
		setupFileUpload('birUpload', 'seller-bir');

		function getSwalBaseConfig() {
			return {
				customClass: {
					popup: 'landly-swal',
					confirmButton: 'landly-swal-confirm'
				},
				showClass: {
					popup: 'landly-swal-show'
				},
				hideClass: {
					popup: 'landly-swal-hide'
				}
			};
		}

		function showSubmitLoading(text) {
			if (typeof Swal === 'undefined') {
				return;
			}

			Swal.fire({
				...getSwalBaseConfig(),
				title: 'Please wait',
				html: text,
				allowOutsideClick: false,
				allowEscapeKey: false,
				showConfirmButton: false,
				iconColor: '#caa46e',
				didOpen: () => {
					Swal.showLoading();
				}
			});
		}

		function showGenericResult(type, title, text) {
			if (typeof Swal === 'undefined') {
				return Promise.resolve();
			}

			return Swal.fire({
				...getSwalBaseConfig(),
				icon: type,
				title,
				text,
				iconColor: '#caa46e',
				confirmButtonText: 'OK'
			});
		}

		async function submitWithFeedback(form, options) {
			if (!form) {
				return;
			}

			form.addEventListener('submit', async function(event) {
				event.preventDefault();

				const submitButton = form.querySelector('button[type="submit"]');
				if (submitButton) {
					submitButton.disabled = true;
				}

				showSubmitLoading(options.loadingText);

				try {
					const response = await fetch(form.action, {
						method: form.method || 'POST',
						body: new FormData(form),
						headers: {
							'X-Requested-With': 'XMLHttpRequest'
						}
					});

					if (response.ok) {
						await showGenericResult('success', options.successTitle, options.successText);

						if (options.onSuccess === 'redirect') {
							const targetWin = window.top || window;
							if (response.redirected && response.url) {
								targetWin.location.href = response.url;
								return;
							}

							targetWin.location.href = '<?= base_url('/') ?>';
							return;
						}

						if (options.onSuccess === 'switchToLogin') {
							form.reset();
							setRole('buyer');
							setAuthMode('login');
						}
					} else {
						let serverMessage = '';
						try {
							const payload = await response.clone().json();
							serverMessage = String(payload && payload.message ? payload.message : '').trim();
						} catch (parseError) {
							serverMessage = '';
						}

						const statusMessage = options.errorByStatus && options.errorByStatus[response.status]
							? options.errorByStatus[response.status]
							: options.errorText;

						const finalMessage = serverMessage !== '' ? serverMessage : statusMessage;

						await showGenericResult('error', options.errorTitle, finalMessage);
					}
				} catch (error) {
					await showGenericResult('error', options.errorTitle, options.errorText);
				} finally {
					if (submitButton) {
						submitButton.disabled = false;
					}
				}
			});
		}

		submitWithFeedback(loginForm, {
			loadingText: 'Checking login credentials...',
			successTitle: 'Login successful',
			successText: 'Taking you to your dashboard.',
			errorTitle: 'Login failed',
			errorText: 'Unable to sign in. Please check your credentials and try again.',
			errorByStatus: {
				403: 'Your seller account is still pending verification. Please wait for approval before signing in.'
			},
			onSuccess: 'redirect'
		});

		submitWithFeedback(signupForm, {
			loadingText: 'Creating your account and validating details...',
			successTitle: 'Account created',
			successText: 'Your registration was completed. You can now sign in.',
			errorTitle: 'Sign-up failed',
			errorText: 'Unable to create your account right now. Please review your details and try again.',
			onSuccess: 'switchToLogin'
		});
	</script>
	<!-- Bootstrap JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
