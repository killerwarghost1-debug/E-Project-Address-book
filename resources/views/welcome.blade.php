<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATELIER | Next-Gen Luxury Beauty & Jewellery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --black: #0A0A0A;
            --white: #FFFFFF;
            --accent: #FF3D8B;
            --accent-glow: #FF3D8B40;
            --accent-light: #FF70A9;
            --neutral-50: #FAFAFA;
            --neutral-100: #F5F5F5;
            --neutral-200: #E5E5E5;
            --neutral-800: #262626;
            --gradient-1: linear-gradient(135deg, #FF3D8B 0%, #FF6B6B 100%);
            --gradient-2: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
            --spacing-unit: 8px;
            --spacing-xs: calc(var(--spacing-unit) * 2);
            --spacing-sm: calc(var(--spacing-unit) * 3);
            --spacing-md: calc(var(--spacing-unit) * 5);
            --spacing-lg: calc(var(--spacing-unit) * 8);
            --spacing-xl: calc(var(--spacing-unit) * 13);
            --radius-sm: 6px;
            --radius-md: 12px;
            --radius-lg: 24px;
            --radius-xl: 48px;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.04);
            --shadow-md: 0 8px 32px rgba(0,0,0,0.08);
            --shadow-lg: 0 20px 60px rgba(0,0,0,0.12);
            --shadow-accent: 0 0 40px var(--accent-glow);
            --transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            --transition-fast: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            --transition-slow: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 80px;
            font-size: 16px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--white);
            color: var(--black);
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--neutral-100);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-light);
        }

        /* Animated Background Elements */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
        }

        .gradient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.15;
        }

        .orb-1 {
            width: 500px;
            height: 500px;
            background: var(--gradient-1);
            top: -200px;
            right: -200px;
            animation: float 20s infinite alternate ease-in-out;
        }

        .orb-2 {
            width: 400px;
            height: 400px;
            background: var(--gradient-2);
            bottom: -150px;
            left: -150px;
            animation: float 25s infinite alternate-reverse ease-in-out;
        }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 50px) scale(1.1); }
        }

        /* Modern Header */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: var(--spacing-md) 0;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 var(--spacing-md);
        }

        .logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.75rem;
            color: var(--black);
            text-decoration: none;
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-dot {
            width: 8px;
            height: 8px;
            background: var(--accent);
            border-radius: 50%;
            position: relative;
            animation: pulse 2s infinite;
        }

        .logo-dot::after {
            content: '';
            position: absolute;
            inset: -4px;
            border: 1px solid var(--accent);
            border-radius: 50%;
            animation: pulse-ring 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 0.8; }
            100% { transform: scale(2); opacity: 0; }
        }

        /* Modern Navigation */
        .nav-container {
            display: flex;
            align-items: center;
            gap: var(--spacing-xl);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: var(--spacing-lg);
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            color: var(--black);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 0;
            position: relative;
            transition: var(--transition);
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            width: 100%;
        }

        .nav-link .link-indicator {
            position: absolute;
            top: -4px;
            right: -8px;
            width: 6px;
            height: 6px;
            background: var(--accent);
            border-radius: 50%;
            opacity: 0;
            transform: scale(0);
            transition: var(--transition);
        }

        .nav-link:hover .link-indicator {
            opacity: 1;
            transform: scale(1);
        }

        /* Header Actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .action-btn {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--neutral-100);
            border: none;
            color: var(--black);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .action-btn:hover {
            background: var(--accent);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--accent);
            color: var(--white);
            font-size: 0.7rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            background: var(--neutral-100);
            border: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            cursor: pointer;
            transition: var(--transition);
        }

        .menu-toggle span {
            width: 20px;
            height: 2px;
            background: var(--black);
            transition: var(--transition);
        }

        .menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }

        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }

        /* Hero Section - Ultra Modern */
        .hero {
            min-height: 100vh;
            padding: 120px var(--spacing-md) var(--spacing-xl);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: var(--spacing-xl);
            align-items: center;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-block;
            padding: 8px 16px;
            background: var(--neutral-100);
            border-radius: var(--radius-xl);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: var(--spacing-md);
            animation: slideIn 0.6s ease-out;
        }

        .hero-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 4.5rem;
            line-height: 1.1;
            margin-bottom: var(--spacing-md);
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 0.8s ease-out 0.2s forwards;
        }

        .hero-title span {
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--neutral-800);
            margin-bottom: var(--spacing-lg);
            max-width: 500px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 0.8s ease-out 0.4s forwards;
        }

        /* Modern Button */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 40px;
            border-radius: var(--radius-md);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: var(--gradient-1);
            color: var(--white);
            box-shadow: var(--shadow-md);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg), var(--shadow-accent);
        }

        .btn-secondary {
            background: transparent;
            color: var(--black);
            border: 2px solid var(--neutral-200);
            margin-left: var(--spacing-sm);
        }

        .btn-secondary:hover {
            border-color: var(--accent);
            color: var(--accent);
            transform: translateY(-3px);
        }

        .btn-icon {
            transition: transform 0.3s ease;
        }

        .btn:hover .btn-icon {
            transform: translateX(4px);
        }

        /* Hero Visual - 3D Effect */
        .hero-visual {
            position: relative;
            height: 600px;
            perspective: 1500px;
        }

        .hero-image-container {
            width: 100%;
            height: 100%;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.6s ease;
        }

        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            transform: translateZ(50px);
            transition: transform 0.6s ease;
        }

        .hero-image-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 100%);
            border-radius: var(--radius-xl);
            backdrop-filter: blur(2px);
        }

        .floating-card {
            position: absolute;
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: var(--spacing-md);
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            animation: float 6s ease-in-out infinite;
        }

        .floating-card:nth-child(1) {
            top: 10%;
            right: -40px;
            animation-delay: 0s;
            z-index: 3;
        }

        .floating-card:nth-child(2) {
            bottom: 20%;
            left: -40px;
            animation-delay: 2s;
            z-index: 3;
        }

        .floating-card-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            background: var(--gradient-1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.25rem;
        }

        /* Products Section - Modern Grid */
        .section {
            padding: var(--spacing-xl) var(--spacing-md);
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: var(--spacing-xl);
        }

        .section-label {
            display: inline-block;
            padding: 8px 20px;
            background: var(--neutral-100);
            border-radius: var(--radius-xl);
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: var(--spacing-sm);
            color: var(--accent);
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 3.5rem;
            margin-bottom: var(--spacing-sm);
            line-height: 1.1;
        }

        .section-title span {
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            font-size: 1.125rem;
            color: var(--neutral-800);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Modern Product Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: var(--spacing-lg);
            max-width: 1400px;
            margin: 0 auto;
        }

        .product-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            overflow: hidden;
            position: relative;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .product-media {
            position: relative;
            height: 400px;
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, transparent 50%);
            opacity: 0;
            transition: var(--transition);
            display: flex;
            align-items: flex-end;
            padding: var(--spacing-md);
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .product-actions {
            display: flex;
            gap: var(--spacing-sm);
            transform: translateY(20px);
            transition: transform 0.4s ease 0.1s;
        }

        .product-card:hover .product-actions {
            transform: translateY(0);
        }

        .product-action-btn {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            background: var(--white);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--black);
            cursor: pointer;
            transition: var(--transition);
        }

        .product-action-btn:hover {
            background: var(--accent);
            color: var(--white);
            transform: translateY(-2px);
        }

        .product-badge {
            position: absolute;
            top: var(--spacing-md);
            left: var(--spacing-md);
            background: var(--accent);
            color: var(--white);
            padding: 8px 16px;
            border-radius: var(--radius-xl);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            z-index: 2;
        }

        .product-info {
            padding: var(--spacing-md);
        }

        .product-category {
            color: var(--neutral-800);
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: var(--spacing-sm);
            display: block;
        }

        .product-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: var(--spacing-sm);
            line-height: 1.3;
        }

        .product-price {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .price-current {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--black);
        }

        .price-original {
            font-size: 1rem;
            color: var(--neutral-800);
            text-decoration: line-through;
            margin-left: var(--spacing-sm);
        }

        .add-to-cart-btn {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            background: var(--gradient-1);
            border: none;
            color: var(--white);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .add-to-cart-btn:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: var(--shadow-accent);
        }

        /* Modern Tabs */
        .category-tabs {
            display: flex;
            justify-content: center;
            gap: var(--spacing-sm);
            margin-bottom: var(--spacing-xl);
            flex-wrap: wrap;
        }

        .category-tab {
            padding: 12px 28px;
            background: transparent;
            border: 2px solid var(--neutral-200);
            border-radius: var(--radius-xl);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .category-tab.active {
            background: var(--gradient-1);
            color: var(--white);
            border-color: transparent;
            box-shadow: var(--shadow-md);
        }

        .category-tab:hover:not(.active) {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* Collection Showcase */
        .collection-showcase {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--spacing-xl);
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
            padding: var(--spacing-xl) 0;
        }

        .collection-visual {
            position: relative;
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .collection-image {
            width: 100%;
            height: 600px;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .collection-visual:hover .collection-image {
            transform: scale(1.05);
        }

        .collection-content {
            padding: var(--spacing-xl);
        }

        .collection-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: var(--spacing-md);
            line-height: 1.1;
        }

        .collection-description {
            font-size: 1.125rem;
            color: var(--neutral-800);
            margin-bottom: var(--spacing-lg);
            line-height: 1.7;
        }

        /* Modern Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: var(--spacing-lg);
            max-width: 1400px;
            margin: 0 auto;
        }

        .feature-card {
            text-align: center;
            padding: var(--spacing-xl);
            background: var(--white);
            border-radius: var(--radius-lg);
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient-1);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.6s ease;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, rgba(255, 61, 139, 0.1) 0%, rgba(255, 107, 107, 0.1) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--spacing-md);
            font-size: 2rem;
            color: var(--accent);
        }

        .feature-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: var(--spacing-sm);
        }

        /* Testimonials Carousel */
        .testimonials-carousel {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            overflow: hidden;
        }

        .testimonials-track {
            display: flex;
            gap: var(--spacing-lg);
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .testimonial-card {
            flex: 0 0 calc(33.333% - 32px);
            background: var(--white);
            border-radius: var(--radius-lg);
            padding: var(--spacing-xl);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .testimonial-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .testimonial-rating {
            color: #FFD700;
            margin-bottom: var(--spacing-md);
        }

        .testimonial-text {
            font-size: 1.125rem;
            color: var(--neutral-800);
            margin-bottom: var(--spacing-lg);
            line-height: 1.7;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }

        .author-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--gradient-1);
        }

        .author-info h4 {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .author-info p {
            color: var(--neutral-800);
            font-size: 0.875rem;
        }

        .carousel-nav {
            display: flex;
            justify-content: center;
            gap: var(--spacing-sm);
            margin-top: var(--spacing-xl);
        }

        .carousel-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--neutral-200);
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .carousel-dot.active {
            background: var(--accent);
            transform: scale(1.2);
        }

        /* Newsletter - Modern */
        .newsletter-section {
            background: linear-gradient(135deg, var(--black) 0%, var(--neutral-800) 100%);
            color: var(--white);
            padding: var(--spacing-xl) var(--spacing-md);
            border-radius: var(--radius-xl);
            margin: var(--spacing-xl) auto;
            max-width: 1200px;
            position: relative;
            overflow: hidden;
        }

        .newsletter-container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .newsletter-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: var(--spacing-md);
        }

        .newsletter-title span {
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .newsletter-subtitle {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: var(--spacing-xl);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .newsletter-form {
            display: flex;
            gap: var(--spacing-sm);
            max-width: 500px;
            margin: 0 auto;
        }

        .newsletter-input {
            flex: 1;
            padding: 20px 24px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-md);
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: var(--transition);
        }

        .newsletter-input:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.15);
        }

        .newsletter-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        /* Footer */
        footer {
            background: var(--neutral-100);
            padding: var(--spacing-xl) var(--spacing-md) var(--spacing-md);
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: var(--spacing-xl);
            max-width: 1400px;
            margin: 0 auto var(--spacing-xl);
        }

        .footer-col h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 1.125rem;
            margin-bottom: var(--spacing-md);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: var(--spacing-sm);
        }

        .footer-links a {
            color: var(--neutral-800);
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a:hover {
            color: var(--accent);
            gap: 12px;
        }

        .social-links {
            display: flex;
            gap: var(--spacing-sm);
            margin-top: var(--spacing-md);
        }

        .social-link {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--black);
            text-decoration: none;
            transition: var(--transition);
        }

        .social-link:hover {
            background: var(--accent);
            color: var(--white);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: var(--spacing-md);
            border-top: 1px solid var(--neutral-200);
            color: var(--neutral-800);
            font-size: 0.875rem;
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-title {
                font-size: 3.5rem;
            }

            .collection-showcase {
                grid-template-columns: 1fr;
            }

            .testimonial-card {
                flex: 0 0 calc(50% - 32px);
            }

            .footer-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: flex;
            }

            .nav-container {
                position: fixed;
                top: 80px;
                left: 0;
                width: 100%;
                background: var(--white);
                flex-direction: column;
                padding: var(--spacing-xl);
                box-shadow: var(--shadow-lg);
                transform: translateY(-100%);
                opacity: 0;
                visibility: hidden;
                transition: var(--transition);
                z-index: 999;
            }

            .nav-container.active {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
            }

            .nav-links {
                flex-direction: column;
                align-items: center;
                width: 100%;
            }

            .hero-title {
                font-size: 2.75rem;
            }

            .section-title {
                font-size: 2.5rem;
            }

            .testimonial-card {
                flex: 0 0 100%;
            }

            .newsletter-form {
                flex-direction: column;
            }

            .floating-card {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2.25rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .footer-container {
                grid-template-columns: 1fr;
            }

            .btn {
                width: 100%;
                margin-bottom: var(--spacing-sm);
            }

            .btn-secondary {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animation">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
    </div>

    <!-- Header -->
    <header id="header">
        <div class="header-container">
            <a href="#" class="logo">
                ATELIER
                <span class="logo-dot"></span>
            </a>

            <button class="menu-toggle" id="menuToggle">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav-container" id="navContainer">
                <ul class="nav-links">
                    <li class="nav-item">
                        <a href="#products" class="nav-link active">
                            Products
                            <span class="link-indicator"></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#collections" class="nav-link">
                            Collections
                            <span class="link-indicator"></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#features" class="nav-link">
                            Features
                            <span class="link-indicator"></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#testimonials" class="nav-link">
                            Testimonials
                            <span class="link-indicator"></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#newsletter" class="nav-link">
                            Newsletter
                            <span class="link-indicator"></span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="header-actions">
                <button class="action-btn">
                    <i class="fas fa-search"></i>
                </button>
                <button class="action-btn">
                    <i class="fas fa-user"></i>
                </button>
                <button class="action-btn">
                    <i class="fas fa-heart"></i>
                </button>
                <button class="action-btn">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-badge">3</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <span class="hero-label">NEW COLLECTION</span>
                <h1 class="hero-title">Redefining <span>Modern Luxury</span> in Beauty</h1>
                <p class="hero-subtitle">Experience the future of cosmetics and jewellery with our cutting-edge collection designed for the avant-garde individual.</p>
                <div>
                    <a href="#products" class="btn btn-primary">
                        Shop Collection
                        <i class="fas fa-arrow-right btn-icon"></i>
                    </a>
                    <a href="#collections" class="btn btn-secondary">
                        View Lookbook
                    </a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-image-container">
                    <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Luxury Cosmetics" class="hero-image">
                    <div class="hero-image-overlay"></div>
                </div>
                <div class="floating-card">
                    <div class="floating-card-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 0.875rem;">Premium Materials</div>
                        <div style="font-size: 0.75rem; color: var(--neutral-800);">Ethically Sourced</div>
                    </div>
                </div>
                <div class="floating-card">
                    <div class="floating-card-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <div>
                        <div style="font-weight: 700; font-size: 0.875rem;">Award Winning</div>
                        <div style="font-size: 0.75rem; color: var(--neutral-800);">Design Excellence</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="section">
        <div class="section-header">
            <span class="section-label">FEATURED PRODUCTS</span>
            <h2 class="section-title">Curated <span>Excellence</span></h2>
            <p class="section-subtitle">Discover our collection of premium cosmetics and jewellery, crafted with precision and passion.</p>
        </div>

        <div class="category-tabs">
            <button class="category-tab active" data-category="all">All Products</button>
            <button class="category-tab" data-category="cosmetics">Cosmetics</button>
            <button class="category-tab" data-category="jewellery">Jewellery</button>
            <button class="category-tab" data-category="new">New Arrivals</button>
        </div>

        <div class="products-grid">
            <!-- Product 1 -->
            <div class="product-card" data-category="cosmetics new">
                <div class="product-media">
                    <img src="https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Lipstick" class="product-image">
                    <div class="product-overlay">
                        <div class="product-actions">
                            <button class="product-action-btn">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="product-action-btn">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-badge">NEW</div>
                </div>
                <div class="product-info">
                    <span class="product-category">Cosmetics</span>
                    <h3 class="product-name">Neo Matte Lipstick - Crimson Wave</h3>
                    <div class="product-price">
                        <div>
                            <span class="price-current">$32</span>
                            <span class="price-original">$40</span>
                        </div>
                        <button class="add-to-cart-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card" data-category="jewellery">
                <div class="product-media">
                    <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Necklace" class="product-image">
                    <div class="product-overlay">
                        <div class="product-actions">
                            <button class="product-action-btn">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="product-action-btn">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-badge">BESTSELLER</div>
                </div>
                <div class="product-info">
                    <span class="product-category">Jewellery</span>
                    <h3 class="product-name">Geometric Gold Necklace</h3>
                    <div class="product-price">
                        <div>
                            <span class="price-current">$380</span>
                            <span class="price-original">$450</span>
                        </div>
                        <button class="add-to-cart-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card" data-category="cosmetics">
                <div class="product-media">
                    <img src="https://images.unsplash.com/photo-1545235617-9465d2a55698?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Eyeshadow" class="product-image">
                    <div class="product-overlay">
                        <div class="product-actions">
                            <button class="product-action-btn">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="product-action-btn">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="product-info">
                    <span class="product-category">Cosmetics</span>
                    <h3 class="product-name">Future Vision Eyeshadow Palette</h3>
                    <div class="product-price">
                        <div>
                            <span class="price-current">$48</span>
                        </div>
                        <button class="add-to-cart-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card" data-category="jewellery new">
                <div class="product-media">
                    <img src="https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Earrings" class="product-image">
                    <div class="product-overlay">
                        <div class="product-actions">
                            <button class="product-action-btn">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="product-action-btn">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-badge">NEW</div>
                </div>
                <div class="product-info">
                    <span class="product-category">Jewellery</span>
                    <h3 class="product-name">Minimalist Diamond Studs</h3>
                    <div class="product-price">
                        <div>
                            <span class="price-current">$220</span>
                        </div>
                        <button class="add-to-cart-btn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Collection Showcase -->
    <section id="collections" class="section" style="background: var(--neutral-50);">
        <div class="collection-showcase">
            <div class="collection-visual">
                <img src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Jewellery Collection" class="collection-image">
            </div>
            <div class="collection-content">
                <h2 class="collection-title">The Architecture Collection</h2>
                <p class="collection-description">Inspired by modern architecture and geometric forms, this collection redefines contemporary jewellery. Each piece is a statement of precision, balance, and timeless design.</p>
                <a href="#" class="btn btn-primary">
                    Explore Architecture
                    <i class="fas fa-arrow-right btn-icon"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="section">
        <div class="section-header">
            <span class="section-label">WHY ATELIER</span>
            <h2 class="section-title">The <span>Future</span> of Luxury</h2>
            <p class="section-subtitle">We're pioneering new standards in beauty and jewellery design.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-atom"></i>
                </div>
                <h3 class="feature-title">Innovative Formulas</h3>
                <p>Advanced cosmetic technology for unparalleled performance and comfort.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3 class="feature-title">Sustainable Luxury</h3>
                <p>Ethically sourced materials and carbon-neutral production processes.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="feature-title">Fast Delivery</h3>
                <p>Express worldwide shipping with carbon offset for all orders.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">Quality Guarantee</h3>
                <p>Lifetime craftsmanship warranty on all jewellery pieces.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="section" style="background: var(--neutral-50);">
        <div class="section-header">
            <span class="section-label">TESTIMONIALS</span>
            <h2 class="section-title">Client <span>Stories</span></h2>
            <p class="section-subtitle">What our community says about the ATELIER experience.</p>
        </div>

        <div class="testimonials-carousel">
            <div class="testimonials-track" id="testimonialsTrack">
                <!-- Testimonial 1 -->
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"ATELIER has completely transformed my beauty routine. The quality is unmatched and the design aesthetic is exactly what I've been looking for."</p>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Sarah" class="author-avatar">
                        <div class="author-info">
                            <h4>Sarah Mitchell</h4>
                            <p>Creative Director</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"The jewellery collection is exceptional. Modern, elegant, and versatile enough for both daily wear and special occasions."</p>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Elena" class="author-avatar">
                        <div class="author-info">
                            <h4>Elena Chen</h4>
                            <p>Architect</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"As someone who values both design and sustainability, ATELIER hits all the right notes. The attention to detail is remarkable."</p>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Maya" class="author-avatar">
                        <div class="author-info">
                            <h4>Maya Rodriguez</h4>
                            <p>Fashion Editor</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-nav">
                <button class="carousel-dot active" data-slide="0"></button>
                <button class="carousel-dot" data-slide="1"></button>
                <button class="carousel-dot" data-slide="2"></button>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section id="newsletter" class="section">
        <div class="newsletter-section">
            <div class="newsletter-container">
                <h2 class="newsletter-title">Join the <span>Revolution</span></h2>
                <p class="newsletter-subtitle">Subscribe for exclusive access to new collections, special offers, and insights into the future of luxury.</p>
                <form class="newsletter-form">
                    <input type="email" class="newsletter-input" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>ATELIER</h3>
                <p>Redefining luxury for the modern era. Where innovation meets elegance.</p>
                <div class="social-links">
                    <a href="#" class="social-link">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link">
                        <i class="fab fa-pinterest"></i>
                    </a>
                    <a href="#" class="social-link">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <a href="#" class="social-link">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

            <div class="footer-col">
                <h3>Shop</h3>
                <ul class="footer-links">
                    <li><a href="#products">All Products</a></li>
                    <li><a href="#products">Cosmetics</a></li>
                    <li><a href="#products">Jewellery</a></li>
                    <li><a href="#products">New Arrivals</a></li>
                    <li><a href="#products">Best Sellers</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Company</h3>
                <ul class="footer-links">
                    <li><a href="#">About ATELIER</a></li>
                    <li><a href="#">Sustainability</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>Support</h3>
                <ul class="footer-links">
                    <li><a href="#">Shipping & Returns</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Size Guide</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2023 ATELIER. All rights reserved. Redefining luxury, one masterpiece at a time.</p>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        const menuToggle = document.getElementById('menuToggle');
        const navContainer = document.getElementById('navContainer');

        menuToggle.addEventListener('click', () => {
            menuToggle.classList.toggle('active');
            navContainer.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!navContainer.contains(e.target) && !menuToggle.contains(e.target)) {
                menuToggle.classList.remove('active');
                navContainer.classList.remove('active');
            }
        });

        // Category Tabs Filtering
        const categoryTabs = document.querySelectorAll('.category-tab');
        const productCards = document.querySelectorAll('.product-card');

        categoryTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs
                categoryTabs.forEach(t => t.classList.remove('active'));
                // Add active class to clicked tab
                tab.classList.add('active');

                const category = tab.dataset.category;

                // Filter products with animation
                productCards.forEach(card => {
                    if (category === 'all' || card.dataset.category.includes(category)) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 10);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Add to Cart Functionality
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        const cartBadge = document.querySelector('.cart-badge');
        let cartCount = 3;

        addToCartButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.stopPropagation();
                
                // Animation
                button.style.transform = 'scale(1.2) rotate(180deg)';
                button.innerHTML = '<i class="fas fa-check"></i>';
                
                // Update cart count
                setTimeout(() => {
                    cartCount++;
                    cartBadge.textContent = cartCount;
                    cartBadge.style.transform = 'scale(1.5)';
                    
                    setTimeout(() => {
                        cartBadge.style.transform = 'scale(1)';
                    }, 300);
                }, 300);
                
                // Reset button
                setTimeout(() => {
                    button.style.transform = 'scale(1) rotate(0deg)';
                    button.innerHTML = '<i class="fas fa-plus"></i>';
                }, 1000);
            });
        });

        // Testimonial Carousel
        const testimonialsTrack = document.getElementById('testimonialsTrack');
        const carouselDots = document.querySelectorAll('.carousel-dot');
        let currentSlide = 0;
        let autoSlideInterval;

        function updateCarousel() {
            const cardWidth = document.querySelector('.testimonial-card').offsetWidth + 32;
            testimonialsTrack.style.transform = `translateX(-${currentSlide * cardWidth}px)`;
            
            // Update dots
            carouselDots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }

        function goToSlide(index) {
            currentSlide = index;
            updateCarousel();
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % 3;
            updateCarousel();
        }

        // Add click events to dots
        carouselDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                clearInterval(autoSlideInterval);
                goToSlide(index);
                startAutoSlide();
            });
        });

        function startAutoSlide() {
            autoSlideInterval = setInterval(nextSlide, 5000);
        }

        // Pause auto-slide on hover
        testimonialsTrack.addEventListener('mouseenter', () => {
            clearInterval(autoSlideInterval);
        });

        testimonialsTrack.addEventListener('mouseleave', () => {
            startAutoSlide();
        });

        // Newsletter Form
        const newsletterForm = document.querySelector('.newsletter-form');
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const input = newsletterForm.querySelector('.newsletter-input');
            const button = newsletterForm.querySelector('.btn');
            
            // Show loading state
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                button.innerHTML = 'Subscribed!';
                button.style.background = 'var(--neutral-800)';
                
                setTimeout(() => {
                    input.value = '';
                    button.innerHTML = 'Subscribe';
                    button.style.background = '';
                    button.disabled = false;
                }, 2000);
            }, 1500);
        });

        // Scroll Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe animated elements
        document.querySelectorAll('.product-card, .feature-card, .testimonial-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('header');
            if (window.scrollY > 100) {
                header.style.padding = 'var(--spacing-sm) 0';
                header.style.boxShadow = 'var(--shadow-md)';
            } else {
                header.style.padding = 'var(--spacing-md) 0';
                header.style.boxShadow = 'none';
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    const headerHeight = document.querySelector('header').offsetHeight;
                    const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Initialize carousel
        updateCarousel();
        startAutoSlide();
    </script>
</body>
</html>