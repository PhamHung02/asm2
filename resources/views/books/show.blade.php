@extends('layouts.app')

@section('title', $book->title . ' - BookStore')

@section('content')
<style>
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    --white: #ffffff;
    --text-dark: #2d3748;
    --text-light: #718096;
    --bg-light: #f7fafc;
    --border-radius: 20px;
    --shadow-light: 0 4px 6px rgba(0, 0, 0, 0.1);
    --shadow-medium: 0 10px 25px rgba(0, 0, 0, 0.15);
    --shadow-heavy: 0 20px 40px rgba(0, 0, 0, 0.2);
    --transition: all 0.3s ease;
}
.book-detail-container {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    padding: 80px 0;
    margin-bottom: 50px;
    position: relative;
    overflow: hidden;
}

.book-detail-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="detail-grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23detail-grain)"/></svg>');
    opacity: 0.3;
}

.book-detail-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-heavy);
    overflow: hidden;
    margin-bottom: 50px;
    position: relative;
}

.book-detail-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
}

.book-image-section {
    position: relative;
    overflow: hidden;
    background: var(--bg-light);
}

.book-main-image {
    width: 100%;
    height: 500px;
    object-fit: cover;
    transition: var(--transition);
}

.book-main-image:hover {
    transform: scale(1.05);
}

.book-image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8));
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition);
}

.book-image-section:hover .book-image-overlay {
    opacity: 1;
}

.book-info-section {
    padding: 3rem;
}

.book-title {
    font-size: clamp(2rem, 4vw, 2.5rem);
    font-weight: 800;
    color: var(--text-dark);
    margin-bottom: 1rem;
    line-height: 1.2;
}

.book-author {
    font-size: 1.3rem;
    color: var(--text-light);
    margin-bottom: 1.5rem;
    font-weight: 500;
}

.category-badge {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 2rem;
    box-shadow: var(--shadow-light);
}

.book-details {
    margin-bottom: 2rem;
}

.detail-item {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    padding: 1.25rem;
    background: var(--bg-light);
    border-radius: 15px;
    transition: var(--transition);
    border: 2px solid transparent;
}

.detail-item:hover {
    background: var(--white);
    border-color: var(--primary-color);
    transform: translateX(5px);
    box-shadow: var(--shadow-light);
}

.detail-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    font-size: 1.2rem;
    box-shadow: var(--shadow-light);
}

.detail-content {
    flex: 1;
}

.detail-label {
    font-weight: 600;
    color: var(--text-dark);
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detail-value {
    font-size: 1.1rem;
    color: var(--text-dark);
    font-weight: 500;
}

.stock-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
}

.stock-available {
    background-color: #d1fae5;
    color: #059669;
}

.stock-low {
    background-color: #fef3c7;
    color: #d97706;
}

.stock-out {
    background-color: #fee2e2;
    color: #dc2626;
}

.book-description {
    background: var(--bg-light);
    padding: 2rem;
    border-radius: var(--border-radius);
    margin-bottom: 2rem;
    border-left: 4px solid var(--primary-color);
}

.description-title {
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.description-text {
    color: var(--text-light);
    line-height: 1.8;
    font-size: 1rem;
}

.book-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 2rem;
}

.action-btn {
    padding: 1rem 2rem;
    border-radius: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.1);
    transition: var(--transition);
}

.action-btn:hover::before {
    left: 0;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: var(--white);
    box-shadow: var(--shadow-medium);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-heavy);
    color: var(--white);
}

.btn-cart {
    background: #f59e0b;
    color: var(--white);
    box-shadow: var(--shadow-light);
}

.btn-cart:hover {
    background: #d97706;
    color: var(--white);
    transform: translateY(-3px);
    box-shadow: var(--shadow-medium);
}

.btn-buy {
    background: #10b981;
    color: var(--white);
    box-shadow: var(--shadow-light);
}

.btn-buy:hover {
    background: #059669;
    color: var(--white);
    transform: translateY(-3px);
    box-shadow: var(--shadow-medium);
}

.related-books {
    margin-top: 3rem;
}

.section-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 2rem;
    text-align: center;
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 2px;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
}

.related-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-light);
    overflow: hidden;
    transition: var(--transition);
    text-decoration: none;
    color: inherit;
}

.related-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-heavy);
    text-decoration: none;
    color: inherit;
}

.related-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    transition: var(--transition);
}

.related-card:hover .related-image {
    transform: scale(1.1);
}

.related-info {
    padding: 1.5rem;
}

.related-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
    line-height: 1.4;
}

.related-author {
    color: var(--text-light);
    font-size: 0.9rem;
    margin-bottom: 0.75rem;
}

.related-price {
    font-size: 1.1rem;
    font-weight: 700;
    color: #e53e3e;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--white);
    text-decoration: none;
    font-weight: 500;
    margin-bottom: 2rem;
    transition: var(--transition);
    padding: 0.75rem 1.5rem;
    background: rgba(255,255,255,0.1);
    border-radius: 25px;
    backdrop-filter: blur(10px);
}

.back-link:hover {
    background: rgba(255,255,255,0.2);
    color: var(--white);
    transform: translateX(-5px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .book-detail-container {
        padding: 60px 0;
    }
    
    .book-info-section {
        padding: 2rem;
    }
    
    .book-actions {
        flex-direction: column;
    }
    
    .action-btn {
        justify-content: center;
    }
    
    .related-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .book-info-section {
        padding: 1.5rem;
    }
    
    .detail-item {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .detail-icon {
        margin-right: 0;
    }
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.book-detail-card {
    animation: fadeInUp 0.8s ease-out;
}

.detail-item {
    animation: fadeInUp 0.6s ease-out;
}

.detail-item:nth-child(1) { animation-delay: 0.1s; }
.detail-item:nth-child(2) { animation-delay: 0.2s; }
.detail-item:nth-child(3) { animation-delay: 0.3s; }
.detail-item:nth-child(4) { animation-delay: 0.4s; }

/* Comments Section Styles */
.comments-section {
    margin-top: 50px;
    margin-bottom: 50px;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: relative;
    z-index: 1;
}

.comments-card {
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-medium);
    padding: 2rem;
    border-left: 4px solid var(--primary-color);
    border: 2px solid #e2e8f0;
    margin-top: 20px;
    position: relative;
    z-index: 2;
}

.comments-header {
    margin-bottom: 2rem;
    border-bottom: 2px solid var(--bg-light);
    padding-bottom: 1rem;
    position: relative;
    z-index: 3;
}

.comments-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-dark);
    margin: 0;
    color: #2d3748;
    text-align: center;
    margin-bottom: 20px;
    position: relative;
    z-index: 4;
}

.comment-form-section {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: var(--bg-light);
    border-radius: 12px;
    background: #f7fafc;
    border: 1px solid #e2e8f0;
    position: relative;
    z-index: 10;
    overflow: visible;
}

.comment-form .form-group {
    margin-bottom: 1rem;
    position: relative;
    z-index: 5;
}

.comment-form textarea {
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    padding: 1rem;
    font-size: 1rem;
    transition: var(--transition);
    resize: vertical;
    width: 100%;
    min-height: 100px;
    position: relative;
    z-index: 5;
}

.comment-form textarea:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.comment-form .btn {
    border-radius: 12px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    background: #667eea;
    color: white;
    border: none;
    cursor: pointer !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    pointer-events: auto !important;
    position: relative !important;
    z-index: 99999 !important;
    transition: all 0.3s ease;
    overflow: visible !important;
    transform: translateZ(0);
    -webkit-transform: translateZ(0);
    -moz-transform: translateZ(0);
    -ms-transform: translateZ(0);
    will-change: transform;
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    touch-action: manipulation;
    -webkit-tap-highlight-color: transparent;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    outline: none !important;
    text-decoration: none !important;
    box-sizing: border-box !important;
    font-family: inherit !important;
    font-size: inherit !important;
    line-height: inherit !important;
    vertical-align: middle !important;
    white-space: nowrap !important;
    text-align: center !important;
    min-height: 44px !important;
    min-width: 44px !important;
    -webkit-user-drag: none !important;
    -khtml-user-drag: none !important;
    -moz-user-drag: none !important;
    -o-user-drag: none !important;
    user-drag: none !important;
}

.comment-form .btn:hover {
    background: #5a67d8;
    transform: translateY(-1px);
    cursor: pointer !important;
    pointer-events: auto !important;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    z-index: 99999 !important;
}

.comment-form .btn:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
    cursor: pointer !important;
    pointer-events: auto !important;
    background: #5a67d8;
    z-index: 99999 !important;
}

.comment-form .btn:active {
    transform: translateY(0);
    cursor: pointer !important;
    pointer-events: auto !important;
    background: #4c51bf;
    z-index: 99999 !important;
}

.comment-form .btn:disabled {
    opacity: 0.6;
    cursor: not-allowed !important;
    transform: none;
    pointer-events: none !important;
    background: #6b7280 !important;
    z-index: 99999 !important;
}

.comment-form .btn.loading {
    position: relative;
    color: transparent;
    z-index: 99999 !important;
}

.comment-form .btn.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid transparent;
    border-top: 2px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    z-index: 99999 !important;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Ensure button is always clickable */
.comment-form .btn,
.comment-form button {
    pointer-events: auto !important;
    cursor: pointer !important;
    position: relative !important;
    z-index: 99999 !important;
    overflow: visible !important;
}

/* Remove any potential overlays that might block the button */
.comment-form-section::before,
.comment-form-section::after {
    display: none !important;
}

/* Ensure no other elements can block the button */
.comment-form-section *::before,
.comment-form-section *::after {
    pointer-events: none !important;
}

/* Ensure button is above everything */
.comment-form .btn,
.comment-form button {
    position: relative !important;
    z-index: 99999 !important;
    pointer-events: auto !important;
    cursor: pointer !important;
    overflow: visible !important;
    transform: translateZ(0);
    -webkit-transform: translateZ(0);
    -moz-transform: translateZ(0);
    -ms-transform: translateZ(0);
    will-change: transform;
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    touch-action: manipulation;
    -webkit-tap-highlight-color: transparent;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    outline: none !important;
    text-decoration: none !important;
    box-sizing: border-box !important;
    font-family: inherit !important;
    font-size: inherit !important;
    line-height: inherit !important;
    vertical-align: middle !important;
    white-space: nowrap !important;
    text-align: center !important;
    min-height: 44px !important;
    min-width: 44px !important;
    -webkit-user-drag: none !important;
    -khtml-user-drag: none !important;
    -moz-user-drag: none !important;
    -o-user-drag: none !important;
    user-drag: none !important;
    -webkit-touch-callout: none !important;
    -webkit-tap-highlight-color: transparent !important;
}

/* Ensure form elements are properly layered */
.comment-form {
    position: relative;
    z-index: 15;
    overflow: visible;
}

.comment-form .form-group {
    position: relative;
    z-index: 10;
}

.comment-form textarea {
    position: relative;
    z-index: 5;
}

.comment-form .btn {
    position: relative;
    z-index: 99999;
    overflow: visible;
    pointer-events: auto !important;
    cursor: pointer !important;
    transform: translateZ(0);
    -webkit-transform: translateZ(0);
    -moz-transform: translateZ(0);
    -ms-transform: translateZ(0);
    will-change: transform;
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    touch-action: manipulation;
    -webkit-tap-highlight-color: transparent;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    outline: none !important;
    text-decoration: none !important;
    box-sizing: border-box !important;
    font-family: inherit !important;
    font-size: inherit !important;
    line-height: inherit !important;
    vertical-align: middle !important;
    white-space: nowrap !important;
    text-align: center !important;
    min-height: 44px !important;
    min-width: 44px !important;
    -webkit-user-drag: none !important;
    -khtml-user-drag: none !important;
    -moz-user-drag: none !important;
    -o-user-drag: none !important;
    user-drag: none !important;
}

.comment-form .btn.success {
    background: #10b981;
}

.comment-form .btn.error {
    background: #ef4444;
}

.comment-form .btn.info {
    background: #3b82f6;
}

.comment-form .btn.warning {
    background: #f59e0b;
}

.comment-form .btn.secondary {
    background: #6b7280;
}

.comment-form .btn.outline {
    background: transparent;
    color: #667eea;
    border: 2px solid #667eea;
}

.comment-form .btn.outline:hover {
    background: #667eea;
    color: white;
}

.comment-form .btn.small {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

.comment-form .btn.large {
    padding: 1rem 2rem;
    font-size: 1.125rem;
}

.comment-form .btn.block {
    display: block;
    width: 100%;
}

.comment-form .btn.rounded {
    border-radius: 50px;
}

.comment-form .btn.flat {
    border-radius: 0;
}

.comment-form .btn.shadow {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.comment-form .btn.shadow:hover {
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.comment-form .btn.gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.comment-form .btn.gradient:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

.comment-form .btn.pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
    }
}

.comment-form .btn.bounce {
    animation: bounce 1s infinite;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    60% {
        transform: translateY(-5px);
    }
}

.comment-form .btn.shake {
    animation: shake 0.5s infinite;
}

@keyframes shake {
    0%, 100% {
        transform: translateX(0);
    }
    10%, 30%, 50%, 70%, 90% {
        transform: translateX(-5px);
    }
    20%, 40%, 60%, 80% {
        transform: translateX(5px);
    }
}

.comment-form .btn.tada {
    animation: tada 1s infinite;
}

@keyframes tada {
    0% {
        transform: scale(1);
    }
    10%, 20% {
        transform: scale(0.9) rotate(-3deg);
    }
    30%, 50%, 70%, 90% {
        transform: scale(1.1) rotate(3deg);
    }
    40%, 60%, 80% {
        transform: scale(1.1) rotate(-3deg);
    }
    100% {
        transform: scale(1) rotate(0);
    }
}

.comment-form .btn.wobble {
    animation: wobble 1s infinite;
}

@keyframes wobble {
    0% {
        transform: translateX(0%);
    }
    15% {
        transform: translateX(-25%) rotate(-5deg);
    }
    30% {
        transform: translateX(20%) rotate(3deg);
    }
    45% {
        transform: translateX(-15%) rotate(-3deg);
    }
    60% {
        transform: translateX(10%) rotate(2deg);
    }
    75% {
        transform: translateX(-5%) rotate(-1deg);
    }
    100% {
        transform: translateX(0%);
    }
}

.comment-form .btn.jello {
    animation: jello 1s infinite;
}

@keyframes jello {
    0%, 11.1% {
        transform: none;
    }
    22.2% {
        transform: skewX(-12.5deg) skewY(-12.5deg);
    }
    33.3% {
        transform: skewX(6.25deg) skewY(6.25deg);
    }
    44.4% {
        transform: skewX(-3.125deg) skewY(-3.125deg);
    }
    55.5% {
        transform: skewX(1.5625deg) skewY(1.5625deg);
    }
    66.6% {
        transform: skewX(-0.78125deg) skewY(-0.78125deg);
    }
    77.7% {
        transform: skewX(0.390625deg) skewY(0.390625deg);
    }
    88.8% {
        transform: skewX(-0.1953125deg) skewY(-0.1953125deg);
    }
    100% {
        transform: none;
    }
}

.comment-form .btn.heartBeat {
    animation: heartBeat 1.3s infinite;
}

@keyframes heartBeat {
    0% {
        transform: scale(1);
    }
    14% {
        transform: scale(1.3);
    }
    28% {
        transform: scale(1);
    }
    42% {
        transform: scale(1.3);
    }
    70% {
        transform: scale(1);
    }
}

.comment-form .btn.hinge {
    animation: hinge 2s infinite;
    transform-origin: top left;
}

@keyframes hinge {
    0% {
        transform: rotate(0);
    }
    20%, 60% {
        transform: rotate(80deg);
    }
    40% {
        transform: rotate(60deg);
    }
    80% {
        transform: rotate(60deg) translateY(0);
    }
    100% {
        transform: translateY(700px);
    }
}

.comment-form .btn.rollIn {
    animation: rollIn 1s infinite;
}

@keyframes rollIn {
    0% {
        opacity: 0;
        transform: translateX(-100%) rotate(-120deg);
    }
    100% {
        opacity: 1;
        transform: translateX(0px) rotate(0deg);
    }
}

.comment-form .btn.rollOut {
    animation: rollOut 1s infinite;
}

@keyframes rollOut {
    0% {
        opacity: 1;
        transform: translateX(0px) rotate(0deg);
    }
    100% {
        opacity: 0;
        transform: translateX(100%) rotate(120deg);
    }
}

.comment-form .btn.zoomIn {
    animation: zoomIn 1s infinite;
}

@keyframes zoomIn {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }
    50% {
        opacity: 1;
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}

.comment-form .btn.zoomOut {
    animation: zoomOut 1s infinite;
}

@keyframes zoomOut {
    0% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0;
    }
    100% {
        opacity: 0;
        transform: scale(0.3);
    }
}

.comment-form .btn.slideInLeft {
    animation: slideInLeft 1s infinite;
}

@keyframes slideInLeft {
    0% {
        transform: translateX(-100%);
        visibility: visible;
    }
    100% {
        transform: translateX(0);
    }
}

.comment-form .btn.slideInRight {
    animation: slideInRight 1s infinite;
}

@keyframes slideInRight {
    0% {
        transform: translateX(100%);
        visibility: visible;
    }
    100% {
        transform: translateX(0);
    }
}

.comment-form .btn.slideInUp {
    animation: slideInUp 1s infinite;
}

@keyframes slideInUp {
    0% {
        transform: translateY(100%);
        visibility: visible;
    }
    100% {
        transform: translateY(0);
    }
}

.comment-form .btn.slideInDown {
    animation: slideInDown 1s infinite;
}

@keyframes slideInDown {
    0% {
        transform: translateY(-100%);
        visibility: visible;
    }
    100% {
        transform: translateY(0);
    }
}

.comment-form .btn.slideOutLeft {
    animation: slideOutLeft 1s infinite;
}

@keyframes slideOutLeft {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-100%);
        visibility: hidden;
    }
}

.comment-form .btn.slideOutRight {
    animation: slideOutRight 1s infinite;
}

@keyframes slideOutRight {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(100%);
        visibility: hidden;
    }
}

.comment-form .btn.slideOutUp {
    animation: slideOutUp 1s infinite;
}

@keyframes slideOutUp {
    0% {
        transform: translateY(0);
    }
    100% {
        transform: translateY(-100%);
        visibility: hidden;
    }
}

.comment-form .btn.slideOutDown {
    animation: slideOutDown 1s infinite;
}

@keyframes slideOutDown {
    0% {
        transform: translateY(0);
    }
    100% {
        transform: translateY(100%);
        visibility: hidden;
    }
}

.comment-form .btn.fadeIn {
    animation: fadeIn 1s infinite;
}

@keyframes fadeIn {
    0% {
        opacity: 0;
    }
    100% {
        opacity: 1;
    }
}

.comment-form .btn.fadeOut {
    animation: fadeOut 1s infinite;
}

@keyframes fadeOut {
    0% {
        opacity: 0;
    }
    100% {
        opacity: 1;
    }
}

.comment-form .btn.fadeInUp {
    animation: fadeInUp 1s infinite;
}

@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

.comment-form .btn.fadeOutUp {
    animation: fadeOutUp 1s infinite;
}

@keyframes fadeOutUp {
    0% {
        opacity: 1;
        transform: translateY(0);
    }
    100% {
        opacity: 0;
        transform: translateY(-30px);
    }
}

.comment-form .btn.fadeInDown {
    animation: fadeInDown 1s infinite;
}

@keyframes fadeInDown {
    0% {
        opacity: 0;
        transform: translateY(-30px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

.comment-form .btn.fadeOutDown {
    animation: fadeOutDown 1s infinite;
}

@keyframes fadeOutDown {
    0% {
        opacity: 1;
        transform: translateY(0);
    }
    100% {
        opacity: 0;
        transform: translateY(30px);
    }
}

.comment-form .btn.fadeInLeft {
    animation: fadeInLeft 1s infinite;
}

@keyframes fadeInLeft {
    0% {
        opacity: 0;
        transform: translateX(-30px);
    }
    100% {
        opacity: 1;
        transform: translateX(0);
    }
}

.comment-form .btn.fadeOutLeft {
    animation: fadeOutLeft 1s infinite;
}

@keyframes fadeOutLeft {
    0% {
        opacity: 1;
        transform: translateX(0);
    }
    100% {
        opacity: 0;
        transform: translateX(-30px);
    }
}

.comment-form .btn.fadeInRight {
    animation: fadeInRight 1s infinite;
}

@keyframes fadeInRight {
    0% {
        opacity: 0;
        transform: translateX(30px);
    }
    100% {
        opacity: 1;
        transform: translateX(0);
    }
}

.comment-form .btn.fadeOutRight {
    animation: fadeOutRight 1s infinite;
}

@keyframes fadeOutRight {
    0% {
        opacity: 1;
        transform: translateX(0);
    }
    100% {
        opacity: 0;
        transform: translateX(30px);
    }
}

.comment-form .btn.flipInX {
    animation: flipInX 1s infinite;
    backface-visibility: visible;
}

@keyframes flipInX {
    0% {
        transform: perspective(400px) rotateX(90deg);
        opacity: 0;
    }
    40% {
        transform: perspective(400px) rotateX(-20deg);
    }
    60% {
        transform: perspective(400px) rotateX(10deg);
    }
    80% {
        transform: perspective(400px) rotateX(-5deg);
    }
    100% {
        transform: perspective(400px) rotateX(0deg);
        opacity: 1;
    }
}

.login-to-comment {
    text-align: center;
    padding: 2rem;
    background: var(--bg-light);
    border-radius: 12px;
    margin-bottom: 2rem;
    background: #f7fafc;
    border: 1px solid #e2e8f0;
}

.login-to-comment a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
}

.login-to-comment a:hover {
    text-decoration: underline;
}

.comments-list {
    margin-top: 2rem;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

.comment-item {
    display: flex;
    gap: 1rem;
    padding: 1.5rem 0;
    border-bottom: 1px solid var(--bg-light);
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 15px;
}

.comment-item.pending-approval {
    opacity: 0.8;
    background: #fef3c7;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #f59e0b;
}

.badge {
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 500;
}

.badge-warning {
    background: #f59e0b;
    color: white;
}

.badge-success {
    background: #10b981;
    color: white;
}

.badge-danger {
    background: #ef4444;
    color: white;
}

.text-warning {
    color: #f59e0b !important;
}

.text-success {
    color: #10b981 !important;
}

.text-danger {
    color: #ef4444 !important;
}

.loading-spinner {
    display: inline-block;
    width: 16px;
    height: 16px;
    border: 2px solid transparent;
    border-top: 2px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    z-index: 99999 !important;
}

.comment-form button:disabled {
    opacity: 0.6;
    cursor: not-allowed !important;
    pointer-events: none !important;
    z-index: 99999 !important;
}

.comment-form button.loading {
    position: relative;
    color: transparent !important;
    cursor: wait !important;
    z-index: 99999 !important;
}

.comment-form button.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid transparent;
    border-top: 2px solid #667eea;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    z-index: 99999 !important;
}

.comment-form button.success {
    background: #10b981;
}

.comment-form button.error {
    background: #ef4444;
}

.comment-form button.info {
    background: #3b82f6;
}

.comment-form button.warning {
    background: #f59e0b;
}

.comment-form button.secondary {
    background: #6b7280;
}

.comment-form button.outline {
    background: transparent;
    color: #667eea;
    border: 2px solid #667eea;
}

.comment-form button.outline:hover {
    background: #667eea;
    color: white;
}

.comment-form button.small {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
}

.comment-form button.large {
    padding: 1rem 2rem;
    font-size: 1.125rem;
}

.comment-form button.block {
    display: block;
    width: 100%;
}

.comment-form button.rounded {
    border-radius: 50px;
}

.comment-form button.flat {
    border-radius: 0;
}

.comment-form button.shadow {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.comment-form button.shadow:hover {
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.comment-form button.gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.comment-form button.gradient:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

.comment-form button.pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
    }
}

.comment-item:last-child {
    border-bottom: none;
}

.comment-item.pending-approval {
    opacity: 0.8;
    background: #fef3c7;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #f59e0b;
}

.comment-avatar {
    flex-shrink: 0;
    color: #667eea;
}

.comment-content {
    flex: 1;
    min-width: 0;
}

.comment-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 0.5rem;
    flex-wrap: wrap;
    justify-content: space-between;
}

.comment-author {
    font-weight: 600;
    color: var(--text-dark);
    color: #2d3748;
    font-size: 16px;
}

.comment-date {
    color: var(--text-light);
    font-size: 0.9rem;
    color: #718096;
    font-size: 14px;
}

.comment-text {
    color: var(--text-dark);
    line-height: 1.6;
    margin-bottom: 0.5rem;
    color: #4a5568;
    font-size: 15px;
    line-height: 1.7;
}

.comment-actions {
    margin-top: 0.5rem;
    margin-top: 10px;
}

.comment-actions .btn-link {
    padding: 0;
    font-size: 0.9rem;
    text-decoration: none;
    color: #e53e3e;
    font-size: 14px;
    background: none;
    border: none;
    cursor: pointer;
}

.comment-actions .btn-link:hover {
    text-decoration: underline;
    color: #c53030;
}

.no-comments {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--text-light);
    color: #718096;
    background: #f7fafc;
    border-radius: 10px;
    border: 1px dashed #e2e8f0;
}

.no-comments i {
    font-size: 3rem;
    margin-bottom: 1rem;
    display: block;
    opacity: 0.5;
}
</style>

<!-- Book Detail Container -->
<section class="book-detail-container">
    <div class="container">
        <a href="{{ route('books.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i>
            Quay lại danh sách sách
        </a>
        
        <div class="book-detail-card">
            <div class="row g-0">
                <div class="col-lg-6">
                    <div class="book-image-section">
                        <img src="{{ $book->image_url }}" 
                             alt="{{ $book->title }}" 
                             class="book-main-image">
                        <div class="book-image-overlay">
                            <div class="text-center text-white">
                                <i class="fas fa-book-open" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                                <h4>Xem chi tiết sách</h4>
            </div>
        </div>
    </div>
</div>

                <div class="col-lg-6">
                <div class="book-info-section">
                    <h1 class="book-title">{{ $book->title }}</h1>
                        <p class="book-author">
                            <i class="fas fa-user me-2"></i>
                            {{ $book->author }}
                        </p>
                        
                        @if($book->category)
                            <span class="category-badge">
                                <i class="fas fa-tags me-1"></i>
                                {{ $book->category->name }}
                            </span>
                        @endif
                        
                    <div class="book-details">
                        <div class="detail-item">
                            <div class="detail-icon">
                                    <i class="fas fa-tag"></i>
                            </div>
                            <div class="detail-content">
                                    <div class="detail-label">Giá</div>
                                    <div class="detail-value">{{ number_format($book->price) }} VNĐ</div>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                            <div class="detail-content">
                                <div class="detail-label">Ngày xuất bản</div>
                                    <div class="detail-value">{{ $book->published_date ? $book->published_date->format('d/m/Y') : 'Chưa cập nhật' }}</div>
                                </div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-hashtag"></i>
                                </div>
                                <div class="detail-content">
                                    <div class="detail-label">ISBN</div>
                                    <div class="detail-value">{{ $book->isbn ?? 'Chưa cập nhật' }}</div>
                            </div>
                        </div>
                        
                                                <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="detail-content">
                                    <div class="detail-label">Ngày tạo</div>
                                    <div class="detail-value">{{ $book->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-eye"></i>
                                </div>
                                <div class="detail-content">
                                    <div class="detail-label">Lượt xem</div>
                                    <div class="detail-value">{{ number_format($book->view_count ?? 0) }}</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fas fa-warehouse"></i>
                            </div>
                            <div class="detail-content">
                                <div class="detail-label">Tình trạng kho</div>
                                <div class="detail-value">
                                    @if($book->quantity == 0)
                                        <span class="stock-badge stock-out">
                                            <i class="fas fa-times-circle me-1"></i>Hết hàng
                                        </span>
                                    @elseif($book->quantity <= 10)
                                        <span class="stock-badge stock-low">
                                            <i class="fas fa-exclamation-circle me-1"></i>Chỉ còn {{ $book->quantity }} cuốn
                                        </span>
                                    @else
                                        <span class="stock-badge stock-available">
                                            <i class="fas fa-check-circle me-1"></i>Còn {{ $book->quantity }} cuốn
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        @if($book->description)
                            <div class="book-description">
                                <h3 class="description-title">
                                    <i class="fas fa-info-circle"></i>
                                    Mô tả
                                </h3>
                                <p class="description-text">{{ $book->description }}</p>
                    </div>
                        @endif
                    
                    <div class="book-actions">
                            <button class="action-btn btn-cart" onclick="addToCart({{ $book->id }}, '{{ $book->title }}')">
                                <i class="fas fa-shopping-cart"></i>
                                Thêm vào giỏ hàng
                            </button>
                            
                            <button class="action-btn btn-buy" onclick="buyNow({{ $book->id }}, '{{ $book->title }}')">
                                <i class="fas fa-credit-card"></i>
                                Mua ngay
                            </button>
                            
                            <a href="{{ route('books.index') }}" class="action-btn btn-primary">
                                <i class="fas fa-books"></i>
                                Xem tất cả sách
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @if(isset($relatedBooks) && $relatedBooks->count() > 0)
        <!-- Related Books Section -->
        <div class="related-books">
            <h2 class="section-title">Sách liên quan</h2>
            <div class="related-grid">
                @foreach($relatedBooks as $relatedBook)
                <a href="{{ route('books.show', $relatedBook->id) }}" class="related-card">
                                            <img src="{{ $relatedBook->image_url }}" 
                         alt="{{ $relatedBook->title }}" 
                         class="related-image">
                    <div class="related-info">
                        <h3 class="related-title">{{ $relatedBook->title }}</h3>
                        <p class="related-author">{{ $relatedBook->author }}</p>
                        <div class="related-price">{{ number_format($relatedBook->price) }} VNĐ</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<script>
    // Direct submit function - defined immediately
    function submitCommentDirect() {
        console.log('=== submitCommentDirect function called! ===');
        
        const content = document.getElementById('commentContent').value.trim();
        const bookId = document.querySelector('input[name="book_id"]').value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        console.log('Content:', content);
        console.log('Book ID:', bookId);
        console.log('CSRF Token:', csrfToken);
        
        if (!content) {
            alert('Vui lòng nhập nội dung bình luận!');
            document.getElementById('commentContent').focus();
            return;
        }
        
        const submitBtn = document.getElementById('submitCommentBtn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang gửi...';
        submitBtn.disabled = true;
        
        console.log('Sending request to:', '{{ route("comments.store") }}');
        
        fetch('{{ route("comments.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                book_id: bookId,
                content: content,
                _token: csrfToken
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Response received:', data);
            if (data.success) {
                alert('Bình luận đã được gửi thành công!');
                document.getElementById('commentContent').value = '';
                
                // Add new comment to the list without reloading
                const commentsList = document.getElementById('commentsList');
                const newComment = createCommentElement(data.comment);
                commentsList.insertBefore(newComment, commentsList.firstChild);
                
                // Update comment count
                updateCommentCount(1);
            } else {
                alert(data.message || 'Có lỗi xảy ra khi gửi bình luận!');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi gửi bình luận!');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }

    // Function to create comment element
    function createCommentElement(comment) {
        const commentDiv = document.createElement('div');
        commentDiv.className = 'comment-item';
        commentDiv.setAttribute('data-comment-id', comment.id);
        
        commentDiv.innerHTML = `
            <div class="comment-avatar">
                <i class="fas fa-user-circle fa-2x text-primary"></i>
            </div>
            <div class="comment-content">
                <div class="comment-header">
                    <span class="comment-author">${comment.user.name}</span>
                    <span class="comment-date">${new Date(comment.created_at).toLocaleString('vi-VN')}</span>
                </div>
                <div class="comment-text">${comment.content}</div>
            </div>
        `;
        
        return commentDiv;
    }

    // Function to update comment count
    function updateCommentCount(increment) {
        const countElement = document.querySelector('.comments-title');
        const currentText = countElement.innerHTML;
        const match = currentText.match(/Bình luận \((\d+)\)/);
        if (match) {
            const currentCount = parseInt(match[1]);
            const newCount = currentCount + increment;
            countElement.innerHTML = `<i class="fas fa-comments me-2"></i>Bình luận (${newCount})`;
        }
    }
</script>

<!-- Comments Section -->
<div class="container">
    <div class="comments-section">
        <div class="row">
            <div class="col-lg-8">
                <div class="comments-card">
                    <div class="comments-header">
                        <h3 class="comments-title">
                            <i class="fas fa-comments me-2"></i>
                            Bình luận ({{ $book->comments->count() }})
                        </h3>
                    </div>

                    <!-- Comment Form -->
                    @auth
                        <div class="comment-form-section">
                            <form id="commentForm" class="comment-form">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <div class="form-group">
                                    <textarea name="content" id="commentContent" class="form-control" 
                                              rows="4" placeholder="Viết bình luận của bạn..." required></textarea>
                                </div>
                                <button type="button" id="submitCommentBtn" class="btn btn-primary" onclick="submitCommentDirect()" style="pointer-events: auto !important; cursor: pointer !important; z-index: 99999 !important;">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Gửi bình luận
                                </button>
                                <button type="button" class="btn btn-warning ms-2" onclick="alert('JavaScript works!'); console.log('Test button clicked');">
                                    <i class="fas fa-bug me-2"></i>Test JS
                                </button>

                            </form>
                        </div>
                    @else
                        <div class="login-to-comment">
                            <p class="text-center text-muted">
                                <i class="fas fa-info-circle me-2"></i>
                                Bạn cần <a href="{{ route('login') }}">đăng nhập</a> để bình luận
                            </p>
                        </div>
                    @endauth

                    <!-- Comments List -->
                    <div class="comments-list" id="commentsList">
                        @foreach($book->comments as $comment)
                            <div class="comment-item" data-comment-id="{{ $comment->id }}">
                                <div class="comment-avatar">
                                    <i class="fas fa-user-circle fa-2x text-primary"></i>
                                </div>
                                <div class="comment-content">
                                    <div class="comment-header">
                                        <span class="comment-author">{{ $comment->user->name }}</span>
                                        <span class="comment-date">{{ $comment->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <div class="comment-text">{{ $comment->content }}</div>
                                    @auth
                                        @if(auth()->id() === $comment->user_id)

                                        @endif
                                    @endauth
                                </div>
                            </div>
                        @endforeach
                        
                        @if($book->comments->count() === 0)
                            <div class="no-comments">
                                <p class="text-center text-muted">
                                    <i class="fas fa-comment-slash me-2"></i>
                                    Chưa có bình luận nào. Hãy là người đầu tiên bình luận!
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop