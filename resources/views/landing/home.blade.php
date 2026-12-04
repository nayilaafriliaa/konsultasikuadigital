
@extends('layouts.apptamu')

@section('title', 'Beranda | Konsultasi Digital KUA Karang Baru')

@section('content')

<style>
:root {
    --kua: #087b49;
    --kua-dark: #045b36;
    --kua-deep: #03452c;
    --kua-soft: #eaf7ef;
    --kua-yellow: #ffd66b;
    --kua-text: #263a30;
    --kua-muted: #718078;
    --kua-bg: #f7faf8;
}

.home-kua {
    font-family: 'Source Sans Pro', 'Segoe UI', sans-serif;
    color: var(--kua-text);
    overflow: hidden;
}

.home-kua .container {
    max-width: 1180px;
}

.home-kua a {
    text-decoration: none;
}

/* =========================
   HERO SLIDER
========================= */

.kua-hero {
    position: relative;
    background: var(--kua-dark);
}

.kua-hero .carousel-item {
    min-height: 555px;
}

.kua-slide {
    min-height: 555px;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 55px 0 75px;
}

.kua-slide::before {
    content: "";
    width: 480px;
    height: 480px;
    border: 75px solid rgba(255,255,255,.06);
    border-radius: 50%;
    position: absolute;
    right: -130px;
    top: -180px;
}

.kua-slide::after {
    content: "";
    width: 220px;
    height: 220px;
    background: rgba(255,255,255,.06);
    border-radius: 50%;
    position: absolute;
    left: -100px;
    bottom: -120px;
}

.slide-konsultasi {
    background: linear-gradient(120deg, #045c37, #078b51);
}

.slide-jadwal {
    background: linear-gradient(120deg, #075b43, #0a9b72);
}

.slide-informasi {
    background: linear-gradient(120deg, #08754a, #13a66a);
}

.kua-hero-text {
    color: white;
    position: relative;
    z-index: 5;
    animation: textEnter .8s ease both;
}

.kua-hero-tag {
    display: inline-block;
    padding: 9px 15px;
    border-radius: 30px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.2);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 20px;
}

.kua-hero-tag i {
    color: var(--kua-yellow);
    margin-right: 7px;
}

.kua-hero-text h1 {
    font-size: clamp(32px, 4vw, 49px);
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -.8px;
    margin-bottom: 18px;
}

.kua-hero-text h1 span {
    color: var(--kua-yellow);
}

.kua-hero-text p {
    font-size: 14px;
    line-height: 1.9;
    color: rgba(255,255,255,.87);
    max-width: 510px;
    margin-bottom: 26px;
}

.kua-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 11px;
}

.btn-kua-yellow,
.btn-kua-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 21px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    transition: .25s;
}

.btn-kua-yellow {
    color: #29452f;
    background: var(--kua-yellow);
    box-shadow: 0 7px 18px rgba(0,0,0,.12);
}

.btn-kua-yellow:hover {
    background: #ffe18e;
    color: #29452f;
    transform: translateY(-3px);
}

.btn-kua-outline {
    color: white;
    border: 1px solid rgba(255,255,255,.65);
}

.btn-kua-outline:hover {
    color: var(--kua-dark);
    background: white;
}

/* =========================
   ILUSTRASI SLIDE 1
   Konsultasi
========================= */

.cartoon-stage {
    height: 390px;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 2;
}

.cartoon-circle {
    width: 325px;
    height: 325px;
    border-radius: 50%;
    background: rgba(255,255,255,.14);
    border: 2px dashed rgba(255,255,255,.32);
    position: absolute;
}

.cartoon-floor {
    width: 350px;
    height: 35px;
    border-radius: 50%;
    background: rgba(0,0,0,.13);
    position: absolute;
    bottom: 23px;
}

.cartoon-character {
    position: absolute;
    font-size: 100px;
    z-index: 3;
    filter: drop-shadow(0 9px 6px rgba(0,0,0,.13));
    animation: characterFloat 4s ease-in-out infinite;
}

.character-left {
    left: 2%;
    bottom: 45px;
}

.character-right {
    right: 1%;
    bottom: 45px;
    animation-delay: .7s;
}

.consultation-board {
    width: 190px;
    height: 225px;
    background: white;
    border-radius: 17px;
    padding: 19px 15px;
    z-index: 4;
    position: relative;
    transform: rotate(-3deg);
    box-shadow: 0 18px 35px rgba(0,0,0,.2);
}

.board-logo {
    width: 40px;
    height: 40px;
    background: var(--kua-soft);
    border-radius: 12px;
    color: var(--kua);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-size: 20px;
}

.consultation-board h5 {
    text-align: center;
    color: var(--kua-dark);
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 14px;
}

.chat-line {
    font-size: 9px;
    padding: 8px;
    background: #edf7f0;
    border-radius: 9px;
    color: #52695b;
    margin-bottom: 8px;
}

.chat-line.reply {
    background: var(--kua);
    color: white;
    margin-left: 25px;
}

.art-note {
    position: absolute;
    z-index: 5;
    background: white;
    color: var(--kua-dark);
    padding: 11px 14px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 700;
    box-shadow: 0 10px 25px rgba(0,0,0,.14);
    animation: noteFloat 4s ease-in-out infinite;
}

.art-note i {
    color: var(--kua);
    margin-right: 6px;
}

.note-one {
    right: 0;
    top: 30px;
}

.note-two {
    left: 0;
    bottom: 35px;
    animation-delay: .8s;
}

/* =========================
   ILUSTRASI SLIDE 2
   Janji temu
========================= */

.appointment-art {
    height: 390px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

.appointment-circle {
    width: 315px;
    height: 315px;
    background: rgba(255,255,255,.14);
    border-radius: 45% 55% 50% 50%;
    position: absolute;
    transform: rotate(-12deg);
}

.calendar-card {
    width: 205px;
    background: white;
    border-radius: 17px;
    padding: 17px;
    position: relative;
    z-index: 4;
    box-shadow: 0 18px 40px rgba(0,0,0,.2);
    transform: rotate(4deg);
}

.calendar-top {
    background: var(--kua);
    color: white;
    padding: 13px;
    border-radius: 11px;
    text-align: center;
    margin-bottom: 14px;
}

.calendar-top small {
    display: block;
    font-size: 9px;
    letter-spacing: 1px;
}

.calendar-top strong {
    display: block;
    font-size: 31px;
    line-height: 1.2;
}

.calendar-days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
    text-align: center;
    font-size: 9px;
    color: #607168;
}

.calendar-days span {
    padding: 5px 0;
    border-radius: 6px;
}

.calendar-days .selected {
    background: var(--kua);
    color: white;
    font-weight: bold;
}

.calendar-status {
    margin-top: 13px;
    padding: 9px;
    background: var(--kua-soft);
    border-radius: 8px;
    color: var(--kua-dark);
    font-size: 9px;
    text-align: center;
    font-weight: 700;
}

.appointment-person {
    position: absolute;
    font-size: 105px;
    z-index: 3;
    bottom: 34px;
    filter: drop-shadow(0 9px 6px rgba(0,0,0,.14));
    animation: characterFloat 4s ease-in-out infinite;
}

.appointment-person.left {
    left: 0;
}

.appointment-person.right {
    right: 0;
    animation-delay: .6s;
}

/* =========================
   ILUSTRASI SLIDE 3
   Informasi
========================= */

.information-art {
    height: 390px;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 2;
}

.information-circle {
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    position: absolute;
}

.book-card {
    width: 205px;
    height: 245px;
    background: #fff;
    border-radius: 16px;
    position: relative;
    z-index: 4;
    padding: 20px 16px;
    box-shadow: 0 18px 40px rgba(0,0,0,.2);
    transform: rotate(-4deg);
}

.book-cover {
    height: 115px;
    border-radius: 11px;
    background: linear-gradient(140deg, #e3f5e9, #b9e4c7);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 57px;
    margin-bottom: 13px;
}

.book-card h5 {
    color: var(--kua-dark);
    font-size: 12px;
    font-weight: 800;
    text-align: center;
    margin-bottom: 8px;
}

.book-line {
    height: 5px;
    border-radius: 10px;
    background: #e7eee9;
    margin: 5px auto;
    width: 85%;
}

.information-person {
    position: absolute;
    bottom: 32px;
    font-size: 105px;
    z-index: 3;
    filter: drop-shadow(0 9px 6px rgba(0,0,0,.14));
    animation: characterFloat 4s ease-in-out infinite;
}

.information-person.left {
    left: 0;
}

.information-person.right {
    right: 0;
    animation-delay: .8s;
}

.kua-hero .carousel-indicators {
    bottom: 17px;
}

.kua-hero .carousel-indicators li {
    width: 9px;
    height: 9px;
    border-radius: 10px;
    border: 0;
    background: rgba(255,255,255,.5);
    margin: 0 5px;
}

.kua-hero .carousel-indicators li.active {
    width: 27px;
    background: var(--kua-yellow);
}

.kua-hero .carousel-control-prev,
.kua-hero .carousel-control-next {
    width: 5%;
    opacity: .65;
}

/* =========================
   ANIMATION
========================= */

@keyframes textEnter {
    from { opacity: 0; transform: translateY(22px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes characterFloat {
    0%,100% { transform: translateY(0) rotate(-2deg); }
    50% { transform: translateY(-10px) rotate(2deg); }
}

@keyframes noteFloat {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* =========================
   QUICK FEATURES
========================= */

.kua-features {
    position: relative;
    z-index: 8;
    margin-top: -32px;
}

.kua-feature-panel {
    background: white;
    padding: 22px 25px;
    border-radius: 15px;
    box-shadow: 0 9px 28px rgba(20,70,40,.09);
    border: 1px solid #edf3ef;
}

.kua-feature {
    display: flex;
    align-items: center;
    gap: 13px;
    height: 100%;
}

.kua-feature-icon {
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    border-radius: 13px;
    background: var(--kua-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--kua);
    font-size: 19px;
}

.kua-feature strong {
    display: block;
    color: var(--kua-dark);
    font-size: 12px;
    margin-bottom: 4px;
}

.kua-feature small {
    display: block;
    color: var(--kua-muted);
    font-size: 11px;
    line-height: 1.5;
}

/* =========================
   SECTION GENERAL
========================= */

.kua-section {
    padding: 78px 0;
}

.kua-section.bg-soft {
    background: var(--kua-bg);
}

.kua-section-heading {
    text-align: center;
    max-width: 660px;
    margin: 0 auto 40px;
}

.kua-section-heading .eyebrow {
    display: inline-block;
    padding: 7px 14px;
    background: var(--kua-soft);
    color: var(--kua);
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-radius: 30px;
    margin-bottom: 13px;
}

.kua-section-heading h2 {
    font-size: 30px;
    font-weight: 800;
    color: var(--kua-dark);
    margin-bottom: 12px;
}

.kua-section-heading p {
    font-size: 13px;
    color: var(--kua-muted);
    line-height: 1.8;
    margin-bottom: 0;
}

/* =========================
   INTRO
========================= */

.kua-intro {
    padding: 75px 0 35px;
}

.kua-intro-illustration {
    min-height: 270px;
    background: #eaf7ef;
    border-radius: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 105px;
    position: relative;
    overflow: hidden;
}

.kua-intro-illustration::before {
    content: "";
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(8,123,73,.08);
    position: absolute;
}

.kua-intro-illustration span {
    position: relative;
    animation: characterFloat 4s ease-in-out infinite;
}

.kua-intro-content .eyebrow {
    color: var(--kua);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.kua-intro-content h2 {
    font-size: 29px;
    font-weight: 800;
    color: var(--kua-dark);
    margin: 12px 0;
}

.kua-intro-content p {
    font-size: 13px;
    line-height: 1.9;
    color: var(--kua-muted);
}

.kua-check-list {
    list-style: none;
    padding: 0;
    margin: 18px 0 22px;
}

.kua-check-list li {
    font-size: 12px;
    margin-bottom: 10px;
    color: #4e6255;
}

.kua-check-list i {
    color: var(--kua);
    margin-right: 8px;
}

/* =========================
   SERVICE CARDS
========================= */

.kua-service-card {
    display: block;
    height: 100%;
    background: white;
    border: 1px solid #eaf0eb;
    border-radius: 15px;
    padding: 24px 21px;
    box-shadow: 0 5px 18px rgba(20,70,40,.04);
    transition: .3s;
}

.kua-service-card:hover {
    transform: translateY(-7px);
    border-color: #b8dfc6;
    box-shadow: 0 13px 30px rgba(20,70,40,.10);
}

.kua-service-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--kua-soft);
    color: var(--kua);
    font-size: 25px;
    margin-bottom: 18px;
    transition: .3s;
}

.kua-service-card:hover .kua-service-icon {
    background: var(--kua);
    color: white;
    transform: rotate(-5deg);
}

.kua-service-card h4 {
    font-size: 15px;
    font-weight: 800;
    color: var(--kua-dark);
    margin-bottom: 9px;
}

.kua-service-card p {
    color: var(--kua-muted);
    font-size: 12px;
    line-height: 1.8;
    min-height: 65px;
    margin-bottom: 14px;
}

.kua-service-link {
    color: var(--kua);
    font-size: 11px;
    font-weight: 800;
}

.kua-service-link i {
    margin-left: 5px;
}

/* =========================
   HIGHLIGHT
========================= */

.kua-highlight {
    background: linear-gradient(120deg, #055d38, #0b9256);
    border-radius: 20px;
    padding: 38px;
    color: white;
    overflow: hidden;
    position: relative;
}

.kua-highlight::after {
    content: "";
    width: 280px;
    height: 280px;
    border: 45px solid rgba(255,255,255,.07);
    border-radius: 50%;
    position: absolute;
    right: -90px;
    top: -120px;
}

.kua-highlight h2 {
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 13px;
    position: relative;
    z-index: 2;
}

.kua-highlight p {
    color: rgba(255,255,255,.85);
    font-size: 13px;
    line-height: 1.9;
    position: relative;
    z-index: 2;
}

.kua-highlight-art {
    text-align: center;
    font-size: 100px;
    position: relative;
    z-index: 2;
    animation: characterFloat 4s ease-in-out infinite;
}

.kua-highlight-points {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 20px;
    position: relative;
    z-index: 2;
}

.kua-highlight-points span {
    font-size: 11px;
    font-weight: 700;
}

.kua-highlight-points i {
    color: var(--kua-yellow);
    margin-right: 6px;
}

/* =========================
   INFORMASI CMS
========================= */

.kua-article-card {
    height: 100%;
    background: white;
    border: 1px solid #eaf0eb;
    border-radius: 14px;
    overflow: hidden;
    transition: .3s;
    box-shadow: 0 5px 18px rgba(20,70,40,.04);
}

.kua-article-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 13px 28px rgba(20,70,40,.10);
}

.kua-article-image {
    height: 190px;
    background: var(--kua-soft);
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.kua-article-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: .4s;
}

.kua-article-card:hover .kua-article-image img {
    transform: scale(1.05);
}

.kua-article-placeholder {
    font-size: 55px;
    color: var(--kua);
}

.kua-article-body {
    padding: 19px;
}

.kua-article-date {
    font-size: 10px;
    color: var(--kua);
    font-weight: 700;
    margin-bottom: 10px;
}

.kua-article-body h4 {
    font-size: 15px;
    font-weight: 800;
    color: var(--kua-dark);
    line-height: 1.5;
    margin-bottom: 10px;
}

.kua-article-body p {
    font-size: 12px;
    color: var(--kua-muted);
    line-height: 1.8;
    margin-bottom: 15px;
}

.kua-article-more {
    font-size: 11px;
    color: var(--kua);
    font-weight: 800;
}

.kua-empty {
    text-align: center;
    background: white;
    border: 1px dashed #cbded0;
    border-radius: 14px;
    padding: 35px 20px;
    color: var(--kua-muted);
}

.kua-empty i {
    display: block;
    color: var(--kua);
    font-size: 35px;
    margin-bottom: 12px;
}

/* =========================
   FAQ
========================= */

.kua-faq-item {
    background: white;
    border: 1px solid #e8efe9;
    border-radius: 11px;
    margin-bottom: 12px;
    overflow: hidden;
}

.kua-faq-question {
    width: 100%;
    border: 0;
    background: white;
    padding: 17px 20px;
    text-align: left;
    color: var(--kua-dark);
    font-size: 13px;
    font-weight: 700;
    position: relative;
    padding-right: 45px;
    cursor: pointer;
}

.kua-faq-question:focus {
    outline: none;
}

.kua-faq-question::after {
    content: "\f107";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    color: var(--kua);
    position: absolute;
    right: 19px;
    top: 50%;
    transform: translateY(-50%);
}

.kua-faq-answer {
    padding: 0 20px 18px;
    font-size: 12px;
    line-height: 1.9;
    color: var(--kua-muted);
}

/* =========================
   CTA
========================= */

.kua-cta {
    padding: 70px 0;
    background: white;
}

.kua-cta-box {
    text-align: center;
    padding: 43px 25px;
    border-radius: 20px;
    background: linear-gradient(120deg, #05643b, #0a9558);
    color: white;
    position: relative;
    overflow: hidden;
}

.kua-cta-box h2 {
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 12px;
    position: relative;
    z-index: 2;
}

.kua-cta-box p {
    max-width: 610px;
    margin: 0 auto 22px;
    font-size: 13px;
    line-height: 1.8;
    color: rgba(255,255,255,.86);
    position: relative;
    z-index: 2;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 991px) {
    .kua-slide,
    .kua-hero .carousel-item {
        min-height: 520px;
    }

    .cartoon-stage,
    .appointment-art,
    .information-art {
        height: 330px;
        margin-top: 20px;
    }

    .cartoon-circle,
    .appointment-circle,
    .information-circle {
        width: 270px;
        height: 270px;
    }

    .cartoon-character,
    .appointment-person,
    .information-person {
        font-size: 82px;
    }

    .consultation-board,
    .calendar-card,
    .book-card {
        transform: scale(.88);
    }
}

@media (max-width: 767px) {
    .kua-slide,
    .kua-hero .carousel-item {
        min-height: auto;
    }

    .kua-slide {
        padding: 48px 0 75px;
    }

    .kua-hero-text {
        text-align: center;
    }

    .kua-hero-text h1 {
        font-size: 33px;
    }

    .kua-hero-text p {
        margin-left: auto;
        margin-right: auto;
        font-size: 13px;
    }

    .kua-hero-actions {
        justify-content: center;
    }

    .cartoon-stage,
    .appointment-art,
    .information-art {
        height: 300px;
        margin-top: 20px;
    }

    .kua-hero .carousel-control-prev,
    .kua-hero .carousel-control-next {
        display: none;
    }

    .kua-features {
        margin-top: -22px;
    }

    .kua-feature-panel {
        padding: 20px;
    }

    .kua-section {
        padding: 58px 0;
    }

    .kua-intro {
        padding-top: 55px;
    }

    .kua-intro-illustration {
        min-height: 220px;
        margin-bottom: 25px;
    }

    .kua-highlight {
        padding: 28px 22px;
        text-align: center;
    }

    .kua-highlight-art {
        margin-top: 20px;
        font-size: 80px;
    }

    .kua-highlight-points {
        justify-content: center;
    }

    .kua-section-heading h2 {
        font-size: 25px;
    }

    .kua-cta-box h2 {
        font-size: 23px;
    }
}

@media (max-width: 420px) {
    .kua-hero-text h1 {
        font-size: 29px;
    }

    .btn-kua-yellow,
    .btn-kua-outline {
        padding: 11px 14px;
        font-size: 11px;
    }

    .cartoon-stage,
    .appointment-art,
    .information-art {
        transform: scale(.91);
        margin-left: -10px;
        margin-right: -10px;
    }

    .kua-article-image {
        height: 175px;
    }
}
</style>


<div class="home-kua">

    {{-- =====================================
         HERO SLIDER
    ====================================== --}}
    <section class="kua-hero">
        <div id="sliderKua" class="carousel slide"
             data-ride="carousel"
             data-interval="6000"
             data-pause="hover">

            <ol class="carousel-indicators">
                <li data-target="#sliderKua" data-slide-to="0" class="active"></li>
                <li data-target="#sliderKua" data-slide-to="1"></li>
                <li data-target="#sliderKua" data-slide-to="2"></li>
            </ol>

            <div class="carousel-inner">

                {{-- SLIDE 1: KONSULTASI --}}
                <div class="carousel-item active">
                    <div class="kua-slide slide-konsultasi">
                        <div class="container">
                            <div class="row align-items-center">

                                <div class="col-lg-6">
                                    <div class="kua-hero-text">
                                        <div class="kua-hero-tag">
                                            <i class="fas fa-heart"></i>
                                            KUA KECAMATAN KARANG BARU
                                        </div>

                                        <h1>
                                            Ruang Konsultasi
                                            <span>Lebih Dekat</span>
                                            dengan Anda.
                                        </h1>

                                        <p>
                                            Sampaikan pertanyaan dan dapatkan pendampingan
                                            seputar pernikahan, keluarga, serta layanan KUA
                                            dengan mudah melalui platform digital.
                                        </p>

                                        <div class="kua-hero-actions">
                                            <a href="{{ route('login.masyarakat') }}"
                                               class="btn-kua-yellow">
                                                <i class="fas fa-comments"></i>
                                                Mulai Konsultasi
                                            </a>

                                            <a href="{{ route('layanan') }}"
                                               class="btn-kua-outline">
                                                Kenali Layanan
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="cartoon-stage">
                                        <div class="cartoon-circle"></div>
                                        <div class="cartoon-floor"></div>

                                        <div class="cartoon-character character-left">
                                            👩🏻‍💼
                                        </div>

                                        <div class="cartoon-character character-right">
                                            👨🏻‍💼
                                        </div>

                                        <div class="consultation-board">
                                            <div class="board-logo">
                                                <i class="fas fa-comments"></i>
                                            </div>

                                            <h5>Konsultasi KUA</h5>

                                            <div class="chat-line">
                                                Assalamu'alaikum, selamat datang.
                                            </div>

                                            <div class="chat-line reply">
                                                Saya ingin berkonsultasi.
                                            </div>

                                            <div class="chat-line">
                                                Tentu, kami siap membantu Anda.
                                            </div>
                                        </div>

                                        <div class="art-note note-one">
                                            <i class="fas fa-comment-dots"></i>
                                            Konsultasi Online
                                        </div>

                                        <div class="art-note note-two">
                                            <i class="fas fa-heart"></i>
                                            Pelayanan Ramah
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>


                {{-- SLIDE 2: JANJI TEMU --}}
                <div class="carousel-item">
                    <div class="kua-slide slide-jadwal">
                        <div class="container">
                            <div class="row align-items-center">

                                <div class="col-lg-6">
                                    <div class="kua-hero-text">
                                        <div class="kua-hero-tag">
                                            <i class="fas fa-calendar-check"></i>
                                            JADWAL KUNJUNGAN
                                        </div>

                                        <h1>
                                            Atur Pertemuan,
                                            <span>Lebih Mudah</span>
                                            dan Terencana.
                                        </h1>

                                        <p>
                                            Tidak perlu bingung mengatur waktu kunjungan.
                                            Ajukan janji temu secara digital dan dapatkan
                                            informasi jadwal pelayanan dari petugas KUA.
                                        </p>

                                        <div class="kua-hero-actions">
                                            <a href="{{ route('login.masyarakat') }}"
                                               class="btn-kua-yellow">
                                                <i class="fas fa-calendar-plus"></i>
                                                Ajukan Janji Temu
                                            </a>

                                            <a href="{{ route('layanan') }}#detail-janji"
                                               class="btn-kua-outline">
                                                Pelajari Layanan
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="appointment-art">
                                        <div class="appointment-circle"></div>

                                        <div class="appointment-person left">
                                            👩🏻‍💻
                                        </div>

                                        <div class="appointment-person right">
                                            🧑🏻‍💼
                                        </div>

                                        <div class="calendar-card">
                                            <div class="calendar-top">
                                                <small>JADWAL KUNJUNGAN</small>
                                                <strong>17</strong>
                                                <small>NOVEMBER 2026</small>
                                            </div>

                                            <div class="calendar-days">
                                                <span>Sn</span>
                                                <span>Sl</span>
                                                <span>Rb</span>
                                                <span>Km</span>
                                                <span>Jm</span>
                                                <span>Sa</span>
                                                <span>Mg</span>

                                                <span>1</span>
                                                <span>2</span>
                                                <span>3</span>
                                                <span>4</span>
                                                <span>5</span>
                                                <span>6</span>
                                                <span>7</span>

                                                <span>8</span>
                                                <span>9</span>
                                                <span>10</span>
                                                <span>11</span>
                                                <span>12</span>
                                                <span>13</span>
                                                <span>14</span>

                                                <span>15</span>
                                                <span>16</span>
                                                <span class="selected">17</span>
                                                <span>18</span>
                                                <span>19</span>
                                                <span>20</span>
                                                <span>21</span>
                                            </div>

                                            <div class="calendar-status">
                                                <i class="fas fa-check-circle"></i>
                                                Pengajuan Jadwal Digital
                                            </div>
                                        </div>

                                        <div class="art-note note-one">
                                            <i class="fas fa-clock"></i>
                                            Jadwal Teratur
                                        </div>

                                        <div class="art-note note-two">
                                            <i class="fas fa-user-check"></i>
                                            Konfirmasi Petugas
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>


                {{-- SLIDE 3: INFORMASI --}}
                <div class="carousel-item">
                    <div class="kua-slide slide-informasi">
                        <div class="container">
                            <div class="row align-items-center">

                                <div class="col-lg-6">
                                    <div class="kua-hero-text">
                                        <div class="kua-hero-tag">
                                            <i class="fas fa-book-open"></i>
                                            INFORMASI DAN PANDUAN
                                        </div>

                                        <h1>
                                            Semua Informasi,
                                            <span>Dalam Satu</span>
                                            Genggaman.
                                        </h1>

                                        <p>
                                            Temukan artikel, panduan pernikahan,
                                            persyaratan dokumen, dan informasi pelayanan
                                            KUA yang dapat dibaca kapan saja.
                                        </p>

                                        <div class="kua-hero-actions">
                                            <a href="{{ route('informasi') }}"
                                               class="btn-kua-yellow">
                                                <i class="fas fa-book-reader"></i>
                                                Baca Informasi
                                            </a>

                                            <a href="{{ route('faq.publik') }}"
                                               class="btn-kua-outline">
                                                Pertanyaan Umum
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="information-art">
                                        <div class="information-circle"></div>

                                        <div class="information-person left">
                                            👰🏻
                                        </div>

                                        <div class="information-person right">
                                            🤵🏻
                                        </div>

                                        <div class="book-card">
                                            <div class="book-cover">
                                                📖
                                            </div>

                                            <h5>Panduan Pernikahan</h5>

                                            <div class="book-line"></div>
                                            <div class="book-line"></div>
                                            <div class="book-line" style="width:60%;"></div>
                                        </div>

                                        <div class="art-note note-one">
                                            <i class="fas fa-file-alt"></i>
                                            Panduan Digital
                                        </div>

                                        <div class="art-note note-two">
                                            <i class="fas fa-lightbulb"></i>
                                            Informasi Bermanfaat
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <a class="carousel-control-prev" href="#sliderKua"
               role="button" data-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </a>

            <a class="carousel-control-next" href="#sliderKua"
               role="button" data-slide="next">
                <span class="carousel-control-next-icon"></span>
            </a>

        </div>
    </section>


    {{-- =====================================
         FITUR UTAMA
    ====================================== --}}
    <section class="kua-features">
        <div class="container">
            <div class="kua-feature-panel">
                <div class="row">

                    <div class="col-lg-4 col-md-4 mb-3 mb-md-0">
                        <div class="kua-feature">
                            <div class="kua-feature-icon">
                                <i class="fas fa-laptop"></i>
                            </div>
                            <div>
                                <strong>Layanan Digital</strong>
                                <small>Akses layanan melalui satu platform.</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4 mb-3 mb-md-0">
                        <div class="kua-feature">
                            <div class="kua-feature-icon">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <div>
                                <strong>Pendampingan Petugas</strong>
                                <small>Bantuan informasi dan konsultasi.</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-4">
                        <div class="kua-feature">
                            <div class="kua-feature-icon">
                                <i class="fas fa-book-open"></i>
                            </div>
                            <div>
                                <strong>Informasi Terpadu</strong>
                                <small>Panduan layanan yang mudah ditemukan.</small>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- =====================================
         TENTANG KONSULTASI DIGITAL
    ====================================== --}}
    <section class="kua-intro">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-5">
                    <div class="kua-intro-illustration">
                        <span>👩🏻‍💼🤝👨🏻‍💼</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="kua-intro-content pl-lg-4">

                        <span class="eyebrow">
                            Tentang Platform Kami
                        </span>

                        <h2>
                            Mengenal Konsultasi Digital KUA Karang Baru
                        </h2>

                        <p>
                            Konsultasi Digital KUA Kecamatan Karang Baru merupakan
                            platform pelayanan informasi dan konsultasi yang
                            dirancang untuk membantu masyarakat memperoleh akses
                            layanan KUA secara lebih praktis dan terarah.
                        </p>

                        <ul class="kua-check-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Mempermudah masyarakat mendapatkan informasi KUA.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Menyediakan sarana konsultasi secara digital.
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                Membantu pengajuan janji temu dengan petugas.
                            </li>
                        </ul>

                        <a href="{{ route('tentang') }}" class="btn-kua-yellow">
                            Kenali KUA Kami
                            <i class="fas fa-arrow-right"></i>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- =====================================
         LAYANAN
    ====================================== --}}
    <section class="kua-section bg-soft" id="layanan">
        <div class="container">

            <div class="kua-section-heading">
                <span class="eyebrow">Layanan Kami</span>
                <h2>Apa yang Bisa Anda Akses?</h2>
                <p>
                    Pilih layanan yang sesuai dengan kebutuhan Anda.
                    Kami hadir untuk membantu memberikan kemudahan pelayanan.
                </p>
            </div>

            <div class="row">

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ route('layanan') }}#detail-konsultasi"
                       class="kua-service-card">
                        <div class="kua-service-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h4>Konsultasi Online</h4>
                        <p>
                            Sampaikan pertanyaan seputar pernikahan,
                            keluarga, dan pelayanan KUA secara digital.
                        </p>
                        <span class="kua-service-link">
                            Pelajari Layanan <i class="fas fa-arrow-right"></i>
                        </span>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ route('layanan') }}#detail-janji"
                       class="kua-service-card">
                        <div class="kua-service-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <h4>Janji Temu Petugas</h4>
                        <p>
                            Ajukan jadwal pertemuan agar kunjungan
                            ke KUA lebih terencana.
                        </p>
                        <span class="kua-service-link">
                            Pelajari Layanan <i class="fas fa-arrow-right"></i>
                        </span>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ route('layanan') }}#detail-verifikasi"
                       class="kua-service-card">
                        <div class="kua-service-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h4>Verifikasi Identitas</h4>
                        <p>
                            Lengkapi data identitas melalui pengunggahan
                            dokumen untuk proses verifikasi.
                        </p>
                        <span class="kua-service-link">
                            Pelajari Layanan <i class="fas fa-arrow-right"></i>
                        </span>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ route('informasi') }}"
                       class="kua-service-card">
                        <div class="kua-service-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h4>Informasi dan Artikel</h4>
                        <p>
                            Baca informasi terbaru, panduan pernikahan,
                            dan berbagai pengetahuan seputar KUA.
                        </p>
                        <span class="kua-service-link">
                            Baca Informasi <i class="fas fa-arrow-right"></i>
                        </span>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ route('faq.publik') }}"
                       class="kua-service-card">
                        <div class="kua-service-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <h4>Pertanyaan Umum</h4>
                        <p>
                            Temukan jawaban dari berbagai pertanyaan
                            yang sering disampaikan masyarakat.
                        </p>
                        <span class="kua-service-link">
                            Lihat Pertanyaan <i class="fas fa-arrow-right"></i>
                        </span>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ route('chatbot') }}"
                       class="kua-service-card">
                        <div class="kua-service-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <h4>Chatbot Bantuan</h4>
                        <p>
                            Dapatkan bantuan awal dan informasi
                            melalui fitur chatbot digital.
                        </p>
                        <span class="kua-service-link">
                            Mulai Bertanya <i class="fas fa-arrow-right"></i>
                        </span>
                    </a>
                </div>

            </div>
        </div>
    </section>


    {{-- =====================================
         HIGHLIGHT
    ====================================== --}}
    <section class="kua-section">
        <div class="container">
            <div class="kua-highlight">

                <div class="row align-items-center">

                    <div class="col-lg-8">
                        <h2>
                            Pelayanan KUA, Lebih Mudah Dijangkau
                        </h2>

                        <p>
                            Kami berupaya menghadirkan pengalaman pelayanan
                            yang informatif, mudah digunakan, dan membantu
                            masyarakat dalam mengakses berbagai kebutuhan
                            layanan KUA.
                        </p>

                        <div class="kua-highlight-points">
                            <span><i class="fas fa-check-circle"></i> Mudah Diakses</span>
                            <span><i class="fas fa-check-circle"></i> Praktis</span>
                            <span><i class="fas fa-check-circle"></i> Informatif</span>
                            <span><i class="fas fa-check-circle"></i> Terarah</span>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="kua-highlight-art">
                            🧑🏻‍💼💚👩🏻‍💼
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- =====================================
         INFORMASI TERBARU DARI CMS
    ====================================== --}}
    <section class="kua-section bg-soft" id="informasi">
        <div class="container">

            <div class="kua-section-heading">
                <span class="eyebrow">Informasi Terbaru</span>
                <h2>Artikel dan Panduan KUA</h2>
                <p>
                    Informasi terbaru yang diterbitkan oleh pengelola
                    akan ditampilkan di bagian ini.
                </p>
            </div>

            <div class="row">

                @forelse ($informasi as $item)

                    <div class="col-lg-4 col-md-6 mb-4">
                        <article class="kua-article-card">

                            <div class="kua-article-image">

                                @if (!empty($item->gambar))

                                    <img
                                        src="{{ asset('fotoupload/informasi/' . $item->gambar) }}"
                                        alt="{{ $item->judul ?? 'Informasi KUA' }}"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                                    <div class="kua-article-placeholder"
                                         style="display:none;">
                                        <i class="fas fa-newspaper"></i>
                                    </div>

                                @else

                                    <div class="kua-article-placeholder">
                                        <i class="fas fa-newspaper"></i>
                                    </div>

                                @endif

                            </div>

                            <div class="kua-article-body">

                                <div class="kua-article-date">
                                    <i class="far fa-calendar-alt"></i>
                                    {{ $item->diterbitkanAt
                                        ? \Illuminate\Support\Carbon::parse($item->diterbitkanAt)->format('d M Y')
                                        : optional($item->created_at)->format('d M Y') }}
                                </div>

                                <h4>
                                    {{ $item->judul ?? 'Informasi KUA' }}
                                </h4>

                                <p>
                                    {{ \Illuminate\Support\Str::limit(
                                        strip_tags($item->isi ?? $item->deskripsi ?? ''),
                                        115
                                    ) }}
                                </p>

                                <a href="{{ url('/informasi/' . $item->id) }}"
                                   class="kua-article-more">
                                    Baca Selengkapnya
                                    <i class="fas fa-arrow-right ml-1"></i>
                                </a>

                            </div>
                        </article>
                    </div>

                @empty

                    <div class="col-12">
                        <div class="kua-empty">
                            <i class="fas fa-newspaper"></i>
                            <strong>Belum Ada Informasi Terbaru</strong>
                            <p class="mb-0 mt-2">
                                Informasi yang diterbitkan akan muncul di sini.
                            </p>
                        </div>
                    </div>

                @endforelse

            </div>

            <div class="text-center mt-3">
                <a href="{{ route('informasi') }}" class="btn-kua-yellow">
                    Lihat Semua Informasi
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </section>


    {{-- =====================================
         FAQ
    ====================================== --}}
    <section class="kua-section" id="faq">
        <div class="container">

            <div class="kua-section-heading">
                <span class="eyebrow">Pusat Bantuan</span>
                <h2>Ada yang Ingin Ditanyakan?</h2>
                <p>
                    Berikut beberapa pertanyaan umum untuk membantu
                    masyarakat memahami layanan KUA.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-9">

                    @forelse ($faq as $index => $item)

                        <div class="kua-faq-item">

                            <button
                                class="kua-faq-question"
                                type="button"
                                data-toggle="collapse"
                                data-target="#kuaFaq{{ $item->id }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">

                                {{ $item->pertanyaan ?? $item->pertanyaan_faq ?? 'Pertanyaan' }}

                            </button>

                            <div id="kuaFaq{{ $item->id }}"
                                 class="collapse {{ $index === 0 ? 'show' : '' }}">

                                <div class="kua-faq-answer">
                                    {{ $item->jawaban ?? $item->jawaban_faq ?? 'Jawaban belum tersedia.' }}
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="kua-empty">
                            <i class="fas fa-question-circle"></i>
                            <strong>Belum Ada Pertanyaan Umum</strong>
                            <p class="mb-0 mt-2">
                                Daftar pertanyaan akan ditampilkan di sini.
                            </p>
                        </div>

                    @endforelse

                    <div class="text-center mt-4">
                        <a href="{{ route('faq.publik') }}"
                           class="btn-kua-yellow">
                            Lihat Semua FAQ
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>


    {{-- =====================================
         CALL TO ACTION
    ====================================== --}}
    <section class="kua-cta">
        <div class="container">
            <div class="kua-cta-box">

                <h2>
                    Mari Mulai Menggunakan Layanan Digital KUA
                </h2>

                <p>
                    Daftar atau masuk ke akun masyarakat untuk mulai
                    menggunakan layanan konsultasi, mengajukan janji temu,
                    dan mengakses berbagai informasi KUA.
                </p>

                <a href="{{ route('login.masyarakat') }}"
                   class="btn-kua-yellow">
                    Masuk ke Akun Masyarakat
                    <i class="fas fa-arrow-right"></i>
                </a>

            </div>
        </div>
    </section>

</div>

@endsection
