<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGAP Banyumas | Sistem Informasi Kebakaran</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --red-dark: #861d13;
            --red-main: #a92719;
            --red-light: #e03c22;
            --text: #292725;
            --muted: #77736f;
            --bg: #f7f6f3;
            --border: #e9e5df;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input {
            font-family: inherit;
        }

       .container {
    width: calc(100% - 40px);
    max-width: 1600px;
    margin: 0 auto;
    padding: 0;
}

        /* NAVBAR */
        .navbar {
            background: white;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-inner {
            width: min(1320px, calc(100% - 48px));
            min-height: 76px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            color: var(--red-dark);
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .brand small {
            display: block;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-top: 3px;
            color: #77736f;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
            font-size: 12px;
            font-weight: 600;
            color: #514d49;
        }

        .nav-links a:hover {
            color: var(--red-light);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 17px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            transition: .2s;
        }

        .btn-red {
            background: var(--red-light);
            color: white;
        }

        .btn-red:hover {
            background: #c53019;
        }

        .btn-outline {
            border-color: #d8c5c1;
            color: var(--red-dark);
            background: white;
        }

        .btn-outline:hover {
            background: #fff5f3;
        }

        .btn-dark {
            background: var(--red-dark);
            color: white;
        }

        .btn-dark:hover {
            background: #6d170f;
        }

    .hero {
    width: 100%;
    min-height: 520px;
    position: relative;
    display: flex;
    align-items: center;
    padding: 65px 8%;
    overflow: hidden;

    background:
        linear-gradient(
            90deg,
            rgba(35, 13, 10, .78) 0%,
            rgba(49, 17, 12, .45) 48%,
            rgba(35, 13, 10, .12) 100%
        ),
        url('/images/karhutla-hero.png') center center / cover no-repeat;
}

        .hero-content {
            width: 100%;
            max-width: 680px;
            display: block;
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: #f7e9e6;
            color: var(--red-dark);
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .6px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: clamp(32px, 4vw, 47px);
            line-height: 1.18;
            letter-spacing: -1.6px;
            color: #292725;
            margin-bottom: 19px;
        }

        .hero h1 span {
            color: var(--red-main);
        }

        .hero-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
            max-width: 530px;
            margin-bottom: 25px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 11px;
        }


.hero-label {
            background: rgba(255,255,255,.14);
            color: #fff;
        }

        .hero h1 {
            color: #fff;
            font-size: clamp(38px, 5vw, 64px);
            line-height: 1.12;
            letter-spacing: -1.6px;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #ffd4c9;
        }

        .hero-description {
            color: #f3e8e4;
            font-size: 15px;
            line-height: 1.9;
            max-width: 570px;
            margin-bottom: 28px;
        }

        .hero-caption {
            position: absolute;
            bottom: 28px;
            left: 8%;
            color: rgba(255,255,255,.88);
            font-size: 10px;
            letter-spacing: 1.3px;
        }

        /* WARNING */
       .alert-bar {
    width: 100%;
    margin: 0;
}

        .alert-bar strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .alert-bar p {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.6;
        }

        /* SECTION */
        .section {
            padding: 48px 0;
        }

        .section-heading {
            margin-bottom: 23px;
        }

        .section-heading .overline {
            color: var(--red-main);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 9px;
        }

        .section-heading h2 {
            font-size: 24px;
            letter-spacing: -.5px;
            margin-bottom: 8px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        /* STATISTICS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 21px;
        }

        .stat-card .stat-label {
            color: var(--muted);
            font-size: 11px;
        }

        .stat-card strong {
            display: block;
            color: var(--red-dark);
            font-size: 29px;
            margin: 12px 0 5px;
        }

        .stat-card small {
            color: #96908a;
            font-size: 10px;
        }

        /* MAP */
        .map-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 20px;
        }

        .map-layout {
            display: flex;
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            background: white;
        }

        .map-sidebar {
            width: 280px;
            min-width: 280px;
            padding: 18px;
            border-right: 1px solid var(--border);
            max-height: 470px;
            overflow-y: auto;
        }

        .map-sidebar h3 {
            font-size: 13px;
            margin-bottom: 13px;
        }

        .map-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .map-stat {
            padding: 12px;
            background: #faf5f3;
            border-radius: 6px;
        }

        .map-stat span {
            display: block;
            font-size: 9px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .map-stat strong {
            font-size: 20px;
            color: var(--red-dark);
        }

        .map-side-section {
            border-top: 1px solid var(--border);
            margin-top: 17px;
            padding-top: 16px;
        }

        #searchMap {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            outline: none;
            font-size: 11px;
        }

        #searchMap:focus {
            border-color: var(--red-main);
        }

        .map-hint {
            color: #8b8580;
            font-size: 10px;
            line-height: 1.7;
        }

        .detail-code {
            color: var(--red-dark);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 13px;
            overflow-wrap: anywhere;
        }

        .detail-row {
            margin-bottom: 10px;
        }

        .detail-row span {
            display: block;
            color: #928b85;
            font-size: 9px;
            margin-bottom: 4px;
        }

        .detail-row strong {
            display: block;
            color: #393632;
            font-size: 10px;
            font-weight: 500;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        #map-landing {
            flex: 1;
            min-width: 0;
            height: 470px;
            z-index: 1;
        }

        .fire-icon {
            background: transparent;
            border: none;
        }

        .fire-icon span {
            font-size: 22px;
            filter: drop-shadow(0 1px 2px rgba(0,0,0,.3));
        }

        .map-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .map-bottom small {
            color: var(--muted);
            font-size: 10px;
        }

        /* LATEST REPORT */
        .report-list {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .report-row {
            padding: 16px 19px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid #eeeae5;
        }

        .report-row:last-child {
            border-bottom: none;
        }

        .report-code {
            color: var(--red-dark);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .report-location {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .report-status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            background: #fff0dc;
            color: #a45e13;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .report-status.verified {
            background: #e8f3e9;
            color: #28653d;
        }

        .report-status.rejected {
            background: #fbe9e7;
            color: #a92719;
        }

        /* EDUCATION */
        .education-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .education-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 22px;
        }

        .education-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            background: #f8eae7;
            color: var(--red-dark);
            border-radius: 8px;
            font-size: 19px;
            margin-bottom: 17px;
        }

        .education-card h3 {
            font-size: 13px;
            margin-bottom: 9px;
        }

        .education-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        /* CTA */
        .cta {
            background: var(--red-dark);
            color: white;
            padding: 32px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .cta h2 {
            font-size: 21px;
            margin-bottom: 9px;
        }

        .cta p {
            color: #ead1cd;
            font-size: 11px;
            line-height: 1.8;
        }

        .cta .btn {
            background: white;
            color: var(--red-dark);
            white-space: nowrap;
        }

        /* FOOTER */
        footer {
            background: #292725;
            color: white;
            padding: 42px 0 18px;
            margin-top: 35px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr 1fr;
            gap: 45px;
        }

        .footer-grid h3,
        .footer-grid h4 {
            margin-bottom: 14px;
            font-size: 14px;
        }

        .footer-grid p,
        .footer-grid a {
            color: #c2bdb7;
            font-size: 10px;
            line-height: 2;
        }

        .footer-links a {
            display: block;
        }

        .footer-links a:hover {
            color: white;
        }

        .copyright {
            margin-top: 30px;
            padding-top: 17px;
            border-top: 1px solid #49443f;
            color: #aaa39c;
            font-size: 9px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
        }

        @media(max-width: 900px) {
            .nav-inner {
                flex-wrap: wrap;
                padding: 13px 0;
            }

            .nav-links {
                order: 3;
                width: 100%;
                flex-wrap: wrap;
                gap: 15px;
            }

            .hero {
                min-height: 470px;
                padding: 55px 32px;
            }

            .hero-content {
                max-width: 650px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .map-layout {
                flex-direction: column;
            }

            .map-sidebar {
                width: 100%;
                min-width: 0;
                max-height: none;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }

            #map-landing {
                width: 100%;
                height: 400px;
                flex: none;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 600px) {
            .container {
                width: calc(100% - 30px);
            }

            .nav-inner {
                width: calc(100% - 30px);
            }

            .nav-links {
                font-size: 10px;
            }

            .nav-actions {
                width: 100%;
            }

            .hero {
                min-height: 520px;
                padding: 55px 22px;
                background-position: center;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero-caption {
                left: 22px;
                font-size: 9px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .education-grid {
                grid-template-columns: 1fr;
            }

            .alert-bar,
            .cta {
                align-items: flex-start;
                flex-direction: column;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .copyright {
                flex-direction: column;
            }
        }

        /* Penyelarasan lebar dan jarak halaman */
        .container {
            width: min(1320px, calc(100% - 64px));
            max-width: 1320px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 0;
            padding-right: 0;
        }

        /* Hero: tetap lebar penuh, tetapi tinggi lebih proporsional */
        .hero {
            min-height: 480px;
            padding: 58px max(32px, calc((100% - 1260px) / 2));
            background-position: center 56%;
            background-size: cover;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero h1 {
            font-size: clamp(36px, 4.2vw, 56px);
            line-height: 1.12;
        }

        .hero-description {
            max-width: 560px;
            font-size: 14px;
            line-height: 1.75;
        }

        /* Peringatan lebih rapat dengan hero dan bagian berikutnya */
        main > section.container {
            width: min(1320px, calc(100% - 64px));
            margin: 0 auto;
        }

        .alert-bar {
            margin-top: 18px;
            padding: 15px 20px;
        }

        /* Kurangi ruang kosong antarbagian */
        .section {
            padding: 34px 0;
        }

        .section-heading {
            margin-bottom: 18px;
        }

        .section-heading h2 {
            font-size: 23px;
        }

        /* Kartu statistik lebih rapi dan seimbang */
        .stats-grid {
            width: 100%;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            min-height: 126px;
            padding: 19px 20px;
        }

        /* Peta memakai lebar penuh area konten dan tinggi konsisten */
        .map-card,
        .map-layout {
            width: 100%;
            max-width: none;
        }

        .map-card {
            padding: 14px;
        }

        .map-sidebar {
            width: 290px;
            min-width: 290px;
            max-height: 500px;
        }

        #map-landing {
            height: 500px;
        }

        .map-bottom {
            margin-top: 12px;
        }

        /* Bagian bawah halaman tidak terlalu berjauhan */
        .report-row {
            padding: 14px 18px;
        }

        .education-card {
            padding: 20px;
        }

        .cta {
            padding: 28px 30px;
        }

        footer {
            margin-top: 20px;
            padding: 36px 0 18px;
        }

        /* Tablet dan ponsel */
        @media (max-width: 900px) {
            .container,
            main > section.container {
                width: calc(100% - 40px);
            }

            .hero {
                min-height: 470px;
                padding: 55px 32px;
                background-position: center;
            }

            .map-sidebar {
                width: 100%;
                min-width: 0;
                max-height: none;
            }

            #map-landing {
                height: 420px;
            }
        }

        @media (max-width: 600px) {
            .container,
            main > section.container {
                width: calc(100% - 30px);
            }

            .hero {
                min-height: 500px;
                padding: 48px 22px 70px;
                background-position: 58% center;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero-description {
                font-size: 13px;
            }

            .section {
                padding: 28px 0;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                min-height: 112px;
                padding: 15px;
            }

            .map-card {
                padding: 9px;
            }

            #map-landing {
                height: 360px;
            }
        }

        .warning-banner {
    width: calc(100% - 40px);
    max-width: 1600px;
    margin: 24px auto 0;
    padding: 18px 22px;
    background: #ffffff;
    border: 1px solid #e8e3df;
    border-left: 4px solid #d83b26;
    border-radius: 7px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.warning-content strong {
    display: block;
    color: #292725;
    font-size: 14px;
    margin-bottom: 6px;
}

.warning-content p {
    margin: 0;
    color: #77716d;
    font-size: 12px;
    line-height: 1.6;
}

.warning-button {
    flex-shrink: 0;
    padding: 11px 20px;
    background: #df3b25;
    color: #fff;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    border-radius: 6px;
}

.warning-button:hover {
    background: #bd2e1c;
}

@media (max-width: 600px) {
    .warning-banner {
        flex-direction: column;
        align-items: flex-start;
    }
}


/* DATA KEJADIAN - DESAIN BARU */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    width: 100%;
}

.stat-card {
    position: relative;
    background: linear-gradient(145deg, #ffffff 0%, #fdfaf8 100%);
    border: 1px solid #eee5df;
    border-radius: 12px;
    padding: 23px 24px;
    min-height: 150px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(70, 35, 20, 0.035);
    transition: all .25s ease;
}

/* Garis aksen bagian atas */
.stat-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--red-main);
}

.stat-card:nth-child(2)::before {
    background: #d69b35;
}

.stat-card:nth-child(3)::before {
    background: #47845d;
}

.stat-card:nth-child(4)::before {
    background: #929292;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(70, 35, 20, 0.08);
    border-color: #dfc9c1;
}

.stat-card .stat-label {
    display: block;
    color: #77716d;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 13px;
}

.stat-card strong {
    display: block;
    color: var(--red-dark);
    font-size: 34px;
    font-weight: 800;
    line-height: 1.2;
    margin: 0 0 9px;
}

.stat-card:nth-child(2) strong {
    color: #b7791f;
}

.stat-card:nth-child(3) strong {
    color: #47765b;
}

.stat-card:nth-child(4) strong {
    color: #777777;
}

.stat-card small {
    display: block;
    color: #96908a;
    font-size: 11px;
}

@media (max-width: 900px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
 
/* Samakan lebar bagian Data Kejadian dengan kotak peringatan */
.section:has(.stats-grid) > .container {
    width: calc(100% - 40px);
    max-width: 1600px;
    margin-left: auto;
    margin-right: auto;
}

/* Kartu memenuhi seluruh lebar bagian */
.stats-grid {
    width: 100%;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
}

/* Pastikan setiap kartu mengikuti lebar kolom */
.stat-card {
    width: 100%;
    min-width: 0;
}

@media (max-width: 900px) {
    .section:has(.stats-grid) > .container {
        width: calc(100% - 40px);
    }
}

@media (max-width: 600px) {
    .section:has(.stats-grid) > .container {
        width: calc(100% - 30px);
    }
}

/* Samakan lebar bagian peta dengan Ringkasan Laporan */
.map-section,
.map-container,
.map-card {
    width: 100%;
    max-width: none;
    box-sizing: border-box;
}

/* Layout panel informasi dan peta */
.map-layout {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    width: 100%;
    max-width: none;
}

/* Area peta memenuhi sisa ruang */
#map {
    width: 100%;
    min-width: 0;
    height: 480px;
}

/* Tampilan layar kecil */
@media (max-width: 768px) {
    .map-layout {
        grid-template-columns: 1fr;
    }

    #map {
        height: 380px;
    }
}

/* Samakan lebar Peta Pantauan dengan Ringkasan Laporan */
#peta > .container {
    width: calc(100% - 40px);
    max-width: 1600px;
    margin-left: auto;
    margin-right: auto;
    padding-left: 0;
    padding-right: 0;
}

/* Tampilan tablet */
@media (max-width: 900px) {
    #peta > .container {
        width: calc(100% - 40px);
    }
}

/* Tampilan ponsel */
@media (max-width: 600px) {
    #peta > .container {
        width: calc(100% - 30px);
    }
}
 

/* Samakan lebar seluruh bagian landing page */
main > section.section > .container,
footer > .container {
    width: calc(100% - 40px);
    max-width: 1600px;
    margin-left: auto;
    margin-right: auto;
    padding-left: 0;
    padding-right: 0;
}

/* Jaga jarak dan lebar di layar tablet */
@media (max-width: 900px) {
    main > section.section > .container,
    footer > .container {
        width: calc(100% - 40px);
    }
}

/* Tampilan ponsel */
@media (max-width: 600px) {
    main > section.section > .container,
    footer > .container {
        width: calc(100% - 30px);
    }
}


.prevention-section {
    padding: 55px 0 65px;
}

.prevention-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
    margin-top: 25px;
}

.prevention-card {
    background: #fff;
    border: 1px solid #e8e5e1;
    border-radius: 12px;
    overflow: hidden;
    transition: transform .2s ease, box-shadow .2s ease;
}

.prevention-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(50, 30, 20, .09);
}

.prevention-card img {
    width: 100%;
    height: 190px;
    object-fit: cover;
    display: block;
}

.prevention-content {
    padding: 20px;
}

.prevention-content h3 {
    font-size: 16px;
    margin: 0 0 9px;
    color: #292522;
}

.prevention-content p {
    font-size: 13px;
    line-height: 1.7;
    color: #77716c;
    margin: 0;
}

@media (max-width: 768px) {
    .prevention-grid {
        grid-template-columns: 1fr;
    }

    .prevention-card img {
        height: 210px;
    }
}


/* FOOTER SIGAP */
.sigap-footer {
    position: relative;
    overflow: hidden;
    background: linear-gradient(
        110deg,
        #861d13 0%,
        #a92719 48%,
        #f26522 100%
    );
    color: #fff;
    padding: 65px 0 30px;
    margin-top: 50px;
}

.sigap-footer::before,
.sigap-footer::after {
    content: "";
    position: absolute;
    right: -100px;
    width: 550px;
    height: 250px;
    border-radius: 50%;
    transform: rotate(-18deg);
    pointer-events: none;
}

.sigap-footer::before {
    bottom: -155px;
    background: rgba(255, 112, 28, 0.28);
}

.sigap-footer::after {
    bottom: -195px;
    background: rgba(111, 15, 12, 0.25);
}

.footer-container {
    position: relative;
    z-index: 1;
    max-width: 1320px;
    width: 90%;
    margin: auto;
}

.footer-main {
    display: grid;
    grid-template-columns: 1.5fr 0.75fr 1fr;
    gap: 65px;
    padding-bottom: 55px;
}

.footer-brand h2 {
    font-size: 27px;
    font-weight: 700;
    margin: 0 0 18px;
    color: #fff;
}

.footer-brand p {
    max-width: 470px;
    font-size: 15px;
    line-height: 1.9;
    color: rgba(255,255,255,0.88);
    margin: 0;
}

.footer-links h3 {
    font-size: 19px;
    font-weight: 700;
    margin: 0 0 20px;
    color: #fff;
}

.footer-links a {
    display: block;
    width: fit-content;
    color: rgba(255,255,255,0.88);
    text-decoration: none;
    font-size: 14px;
    margin-bottom: 12px;
    transition: 0.2s ease;
}

.footer-links a:hover {
    color: #fff;
    transform: translateX(4px);
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.3);
    padding-top: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    font-size: 13px;
    color: rgba(255,255,255,0.85);
}

@media (max-width: 768px) {
    .sigap-footer {
        padding: 45px 0 25px;
    }

    .footer-main {
        grid-template-columns: 1fr;
        gap: 30px;
        padding-bottom: 30px;
    }

    .footer-brand p {
        max-width: 100%;
    }

    .footer-bottom {
        flex-direction: column;
        align-items: flex-start;
        line-height: 1.7;
    }
}


/* OVERRIDE WARNA FOOTER SIGAP */
footer.sigap-footer {
    background: linear-gradient(
        110deg,
        #861d13 0%,
        #a92719 50%,
        #f26522 100%
    ) !important;

    color: #ffffff !important;
    position: relative;
    overflow: hidden;
}

/* Pastikan seluruh teks footer putih */
footer.sigap-footer h2,
footer.sigap-footer h3,
footer.sigap-footer p,
footer.sigap-footer a,
footer.sigap-footer span {
    color: #ffffff !important;
}

/* Aksen lengkungan gradasi */
footer.sigap-footer::before {
    content: "";
    position: absolute;
    width: 600px;
    height: 300px;
    right: -150px;
    bottom: -190px;
    border-radius: 50%;
    background: rgba(255, 130, 35, 0.25);
    pointer-events: none;
}

footer.sigap-footer::after {
    content: "";
    position: absolute;
    width: 650px;
    height: 260px;
    right: -180px;
    bottom: -220px;
    border-radius: 50%;
    background: rgba(100, 15, 10, 0.22);
    pointer-events: none;
}

footer.sigap-footer .footer-container {
    position: relative;
    z-index: 2;
}


/* FOOTER SIGAP - PENYESUAIAN AKHIR */
footer.sigap-footer {
    background: linear-gradient(
        110deg,
        #76180f 0%,
        #982319 55%,
        #bd3b20 100%
    ) !important;
    color: #fff;
    padding: 42px 0 20px;
    margin-top: 35px;
    position: relative;
    overflow: hidden;
}

/* Area isi footer */
footer.sigap-footer .footer-container {
    width: min(1320px, calc(100% - 64px));
    max-width: 1320px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

/* Susunan kolom */
footer.sigap-footer .footer-main {
    display: grid;
    grid-template-columns: 1.5fr 0.7fr 1fr;
    gap: 55px;
    padding-bottom: 35px;
}

/* Nama SIGAP */
footer.sigap-footer .footer-brand h2 {
    font-size: 22px;
    margin-bottom: 12px;
    font-weight: 700;
}

/* Deskripsi */
footer.sigap-footer .footer-brand p {
    max-width: 440px;
    font-size: 12px;
    line-height: 1.8;
    color: rgba(255,255,255,.85);
}

/* Judul kolom */
footer.sigap-footer .footer-links h3 {
    font-size: 14px;
    margin-bottom: 15px;
}

/* Tautan */
footer.sigap-footer .footer-links a {
    font-size: 11px;
    margin-bottom: 9px;
    color: rgba(255,255,255,.85);
}

/* Bagian copyright */
footer.sigap-footer .footer-bottom {
    border-top: 1px solid rgba(255,255,255,.22);
    padding-top: 17px;
    font-size: 10px;
    color: rgba(255,255,255,.8);
}

/* Aksen lengkungan yang lebih halus */
footer.sigap-footer::before {
    width: 500px;
    height: 180px;
    right: -170px;
    bottom: -125px;
    background: rgba(235, 105, 45, .13);
}

footer.sigap-footer::after {
    width: 550px;
    height: 150px;
    right: -190px;
    bottom: -135px;
    background: rgba(75, 10, 8, .15);
}

@media (max-width: 768px) {
    footer.sigap-footer .footer-container {
        width: calc(100% - 36px);
    }

    footer.sigap-footer .footer-main {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    footer.sigap-footer .footer-bottom {
        flex-direction: column;
        align-items: flex-start;
    }
}


    </style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="nav-inner">

        <a href="/" class="brand">
            SIGAP Banyumas
            <small>TANGGAP KEBAKARAN KAB. BANYUMAS</small>
        </a>

        <nav class="nav-links">
            <a href="/">Beranda</a>
            <a href="#peta">Peta Pantauan</a>
            <a href="#laporan">Kejadian</a>
            <a href="#status">Cek Status</a>
            <a href="#edukasi">Edukasi</a>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('login') }}" class="btn btn-outline">
                Login Petugas
            </a>

            <a href="{{ url('/laporan/create') }}" class="btn btn-red">
                + Lapor Kebakaran
            </a>
        </div>

    </div>
</header>

<main>

    <!-- HERO FULL WIDTH -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-label">
                INFORMASI DAN PELAPORAN KARHUTLA
            </div>

            <h1>
                Tanggap Lebih Cepat,<br>
                <span>Lindungi Banyumas.</span>
            </h1>

            <p class="hero-description">
                SIGAP Banyumas merupakan layanan informasi dan pelaporan
                kebakaran hutan dan lahan. Masyarakat dapat menyampaikan
                laporan kejadian serta memantau informasi penanganannya
                melalui satu layanan.
            </p>

            <div class="hero-buttons">
                <a href="{{ url('/laporan/create') }}" class="btn btn-red">
                    🔥 Laporkan Kebakaran
                </a>

                <a href="#peta" class="btn btn-outline">
                    Lihat Peta Pantauan
                </a>
            </div>
        </div>

        <div class="hero-caption">
            TANGGAP • LAPORKAN • LINDUNGI LINGKUNGAN
        </div>
    </section>

    <!-- PERINGATAN -->
    <div class="warning-banner">
    <div class="warning-content">
        <strong>⚠ Perhatikan potensi kebakaran di sekitar Anda</strong>
        <p>
            Hindari pembakaran terbuka dan segera laporkan jika menemukan
            kejadian kebakaran hutan atau lahan.
        </p>
    </div>

    <a href="{{ route('laporan.create') }}" class="warning-button">
        Buat Laporan
    </a>
</div>

    <!-- STATISTIK -->
    <section class="section">
        <div class="container">

            <div class="section-heading">
                <div class="overline">DATA KEJADIAN</div>
                <h2>Ringkasan Laporan</h2>
                <p>Data laporan kejadian yang telah memiliki titik koordinat.</p>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <span class="stat-label">Titik Terpetakan</span>
                    <strong>{{ $laporanPeta->count() }}</strong>
                    <small>Laporan dengan koordinat</small>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Menunggu</span>
                    <strong>{{ $laporanPeta->where('status', 'Menunggu')->count() }}</strong>
                    <small>Menunggu verifikasi</small>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Terverifikasi</span>
                    <strong>{{ $laporanPeta->whereIn('status', ['Terverifikasi', 'Disetujui'])->count() }}</strong>
                    <small>Laporan terverifikasi</small>
                </div>

                <div class="stat-card">
                    <span class="stat-label">Ditolak</span>
                    <strong>{{ $laporanPeta->where('status', 'Ditolak')->count() }}</strong>
                    <small>Laporan tidak disetujui</small>
                </div>

            </div>
        </div>
    </section>

    <!-- PETA -->
    <section class="section" id="peta">
        <div class="container">

            <div class="section-heading">
                <div class="overline">PEMANTAUAN WILAYAH</div>
                <h2>Peta Pantauan Kebakaran</h2>
                <p>
                    Lokasi kejadian kebakaran hutan dan lahan di Kabupaten Banyumas.
                    Klik titik api untuk melihat informasi laporan.
                </p>
            </div>

            <div class="map-card">

                <div class="map-layout">

                    <aside class="map-sidebar">

                        <h3>Ringkasan Kejadian</h3>

                        <div class="map-stats">

                            <div class="map-stat">
                                <span>Titik Terpetakan</span>
                                <strong>{{ $laporanPeta->count() }}</strong>
                            </div>

                            <div class="map-stat">
                                <span>Menunggu</span>
                                <strong>{{ $laporanPeta->where('status', 'Menunggu')->count() }}</strong>
                            </div>

                            <div class="map-stat">
                                <span>Terverifikasi</span>
                                <strong>{{ $laporanPeta->whereIn('status', ['Terverifikasi', 'Disetujui'])->count() }}</strong>
                            </div>

                            <div class="map-stat">
                                <span>Ditolak</span>
                                <strong>{{ $laporanPeta->where('status', 'Ditolak')->count() }}</strong>
                            </div>

                        </div>

                        <div class="map-side-section">
                            <h3>Cari Kejadian</h3>

                            <input
                                type="text"
                                id="searchMap"
                                placeholder="Kode laporan atau lokasi..."
                            >

                            <p id="searchResult" class="map-hint" style="display:none; margin-top:8px;"></p>
                        </div>

                        <div class="map-side-section">
                            <h3>Informasi Kejadian</h3>

                            <p id="detailHint" class="map-hint">
                                Pilih salah satu titik api untuk melihat detail kejadian.
                            </p>

                            <div id="detailContent" style="display:none;">

                                <div id="detailCode" class="detail-code"></div>

                                <div class="detail-row">
                                    <span>Lokasi</span>
                                    <strong id="detailLocation"></strong>
                                </div>

                                <div class="detail-row">
                                    <span>Waktu Kejadian</span>
                                    <strong id="detailTime"></strong>
                                </div>

                                <div class="detail-row">
                                    <span>Deskripsi</span>
                                    <strong id="detailDescription"></strong>
                                </div>

                                <div class="detail-row">
                                    <span>Status</span>
                                    <strong id="detailStatus"></strong>
                                </div>

                                <div class="detail-row">
                                    <span>Tingkat Risiko</span>
                                    <strong id="detailRisk"></strong>
                                </div>

                            </div>
                        </div>

                        <div class="map-side-section">
                            <h3>Legenda</h3>
                            <p class="map-hint">🔥 Titik kejadian kebakaran</p>
                        </div>

                    </aside>

                    <div id="map-landing"></div>

                </div>

                <div class="map-bottom">
                    <small>Sumber peta: © OpenStreetMap</small>

                    <a href="{{ route('peta.index') }}" class="btn btn-dark">
                        Lihat Peta Lengkap →
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- KEJADIAN TERBARU -->
    <section class="section" id="laporan">
        <div class="container">

            <div class="section-heading">
                <div class="overline">INFORMASI LAPORAN</div>
                <h2>Kejadian Terbaru</h2>
                <p>Daftar laporan yang masuk ke sistem SIGAP.</p>
            </div>

            <div class="report-list">

                @forelse($laporanPeta->sortByDesc('created_at')->take(5) as $item)

                    <div class="report-row">

                        <div>
                            <div class="report-code">
                                {{ $item->kode_laporan }}
                            </div>

                            <div class="report-location">
                                {{ $item->lokasi }}
                                <br>
                                {{ $item->waktu_kejadian }}
                            </div>
                        </div>

                        @php
                            $statusClass = match($item->status) {
                                'Terverifikasi', 'Disetujui' => 'verified',
                                'Ditolak' => 'rejected',
                                default => ''
                            };
                        @endphp

                        <span class="report-status {{ $statusClass }}">
                            {{ $item->status ?? 'Belum ada status' }}
                        </span>

                    </div>

                @empty

                    <div style="padding:25px; text-align:center; color:#777; font-size:12px;">
                        Belum ada laporan kejadian yang memiliki koordinat.
                    </div>

                @endforelse

            </div>

        </div>
    </section>

    <!-- CEK STATUS -->
    <section class="section" id="status">
        <div class="container">

            <div class="cta">
                <div>
                    <h2>Sudah Membuat Laporan?</h2>
                    <p>
                        Periksa perkembangan laporan menggunakan nomor tiket
                        yang diperoleh setelah mengirimkan laporan.
                    </p>
                </div>

                <a href="{{ url('/cek-status') }}" class="btn">
                    Cek Status Laporan →
                </a>
            </div>

        </div>
    </section>

    <!-- EDUKASI -->
    
<section class="section prevention-section">
    <div class="container">
        <div class="section-heading">
            <span class="section-label">INFORMASI MASYARAKAT</span>
            <h2>Langkah Pencegahan Karhutla</h2>
            <p>Hal sederhana yang dapat dilakukan untuk mengurangi risiko kebakaran.</p>
        </div>

        <div class="prevention-grid">
            <article class="prevention-card">
                <img src="{{ asset('images/hindari-karhutla.png') }}"
                     alt="Pencegahan pembakaran terbuka">
                <div class="prevention-content">
                    <h3>Hindari Pembakaran Terbuka</h3>
                    <p>Jangan membakar sampah atau membuka lahan menggunakan api, terutama saat cuaca kering.</p>
                </div>
            </article>

            <article class="prevention-card">
                <img src="{{ asset('images/bersihkan.png') }}"
                     alt="Menjaga kebersihan lingkungan">
                <div class="prevention-content">
                    <h3>Jaga Kebersihan Lingkungan</h3>
                    <p>Bersihkan daun kering dan bahan yang mudah terbakar di sekitar lingkungan.</p>
                </div>
            </article>

            <article class="prevention-card">
                <img src="{{ asset('images/hubungi-segera.png') }}"
                     alt="Melaporkan kejadian kebakaran">
                <div class="prevention-content">
                    <h3>Segera Laporkan</h3>
                    <p>Jika menemukan titik api, segera sampaikan laporan agar dapat ditindaklanjuti petugas.</p>
                </div>
            </article>
        </div>
    </div>
</section>


</main>


<!-- FOOTER -->
<footer class="sigap-footer">
    <div class="footer-container">

        <div class="footer-main">

            <div class="footer-brand">
                <h2>SIGAP Banyumas</h2>
                <p>
                    Sistem Informasi Gerak Atasi Kebakaran Kabupaten Banyumas.
                    Sarana informasi dan pelaporan kejadian kebakaran hutan
                    dan lahan bagi masyarakat.
                </p>
            </div>

            <div class="footer-links">
                <h3>Menu</h3>
                <a href="/">Beranda</a>
                <a href="#peta">Peta Pantauan</a>
                <a href="#laporan">Kejadian Terbaru</a>
                <a href="#edukasi">Edukasi</a>
            </div>

            <div class="footer-links">
                <h3>Layanan</h3>
                <a href="{{ url('/laporan/create') }}">Pelaporan Kejadian</a>
                <a href="#peta">Pemantauan Titik Kebakaran</a>
                <a href="{{ url('/cek-status') }}">Informasi Status Laporan</a>
                <a href="#edukasi">Informasi Pencegahan Karhutla</a>
            </div>

        </div>

        <div class="footer-bottom">
            <span>© 2026 SIGAP Kabupaten Banyumas.</span>
            <span>Sistem Informasi Gerak Atasi Kebakaran</span>
        </div>

    </div>
</footer>


<!-- LEAFLET -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const map = L.map('map-landing').setView(
        [-7.43, 109.23],
        10
    );

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }
    ).addTo(map);

    const laporanPeta = @json($laporanPeta);

    const ikonApi = L.divIcon({
        html: '<span>🔥</span>',
        className: 'fire-icon',
        iconSize: [28, 30],
        iconAnchor: [14, 25]
    });

    const daftarMarker = [];

    function tampilkanDetail(item) {

        document.getElementById('detailHint').style.display = 'none';
        document.getElementById('detailContent').style.display = 'block';

        document.getElementById('detailCode').textContent =
            '🔥 ' + (item.kode_laporan || '-');

        document.getElementById('detailLocation').textContent =
            item.lokasi || '-';

        document.getElementById('detailTime').textContent =
            item.waktu_kejadian || '-';

        document.getElementById('detailDescription').textContent =
            item.deskripsi || '-';

        document.getElementById('detailStatus').textContent =
            item.status || '-';

        document.getElementById('detailRisk').textContent =
            item.tingkat_risiko || '-';
    }

    laporanPeta.forEach(function(item) {

        const lat = parseFloat(item.latitude);
        const lng = parseFloat(item.longitude);

        if (
            !Number.isFinite(lat) ||
            !Number.isFinite(lng) ||
            lat < -90 || lat > 90 ||
            lng < -180 || lng > 180
        ) {
            return;
        }

        const marker = L.marker([lat, lng], {
            icon: ikonApi
        }).addTo(map);

        marker.on('click', function() {
            tampilkanDetail(item);
        });

        daftarMarker.push({
            marker: marker,
            item: item
        });

    });

    const searchInput = document.getElementById('searchMap');

    searchInput.addEventListener('input', function() {

        const keyword = this.value.toLowerCase().trim();

        const hasil = daftarMarker.filter(function(data) {

            const kode = (data.item.kode_laporan || '').toLowerCase();
            const lokasi = (data.item.lokasi || '').toLowerCase();

            return kode.includes(keyword) ||
                   lokasi.includes(keyword);
        });

        const info = document.getElementById('searchResult');

        if (keyword === '') {

            info.style.display = 'none';

            daftarMarker.forEach(function(data) {
                data.marker.addTo(map);
            });

            return;
        }

        info.style.display = 'block';
        info.textContent = hasil.length + ' laporan ditemukan.';

        daftarMarker.forEach(function(data) {
            map.removeLayer(data.marker);
        });

        hasil.forEach(function(data) {
            data.marker.addTo(map);
        });

        if (hasil.length > 0) {

            const pertama = hasil[0];

            map.setView(
                pertama.marker.getLatLng(),
                13
            );

            tampilkanDetail(pertama.item);
        }

    });

    setTimeout(function() {
        map.invalidateSize();
    }, 300);

});
</script>

</body>
</html>