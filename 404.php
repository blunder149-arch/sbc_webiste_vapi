<?php
http_response_code(404);
header('Content-Type: text/html; charset=UTF-8');

$doc_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
$proj_root = str_replace('\\', '/', realpath(__DIR__) ?: __DIR__);
$sub_path = '';
if ($doc_root !== '' && strpos($proj_root, $doc_root) === 0) {
    $sub_path = trim(substr($proj_root, strlen($doc_root)), '/');
}
$home = '/' . ($sub_path !== '' ? $sub_path . '/' : '');
$products = $home . 'all-products';
$contact = $home . 'contact-us';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Page not found | Shree Balaji Corporation</title><link rel="shortcut icon" href="<?= $home ?>images/fav.svg">
    <style>
        a {
            text-decoration: none
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            color: #102e53;
            font: 16px Arial, sans-serif;
            min-height: 100svh;
            display: flex;
            flex-direction: column
        }

        header,
        footer,
        nav,
        a,
        .actions {
            display: flex;
            align-items: center
        }

        header,
        footer {
            justify-content: space-between;
            padding: 0 7%;
            height: 84px;
            border-bottom: 1px solid #e1e7ee
        }

        b {
            font: bold italic 40px Arial;
            letter-spacing: -3px;
            -webkit-text-stroke: 1.6px
        }

        b:before {
            content: '';
            display: inline-block;
            width: 14px;
            height: 28px;
            background: repeating-linear-gradient(#ff761f 0 7px, transparent 7px 10px);
            transform: skew(-15deg);
            margin-right: 5px
        }

        nav {
            gap: 32px
        }

        a {
            background: none;
            border: 0;
            color: inherit;
            font: bold 15px Arial;
            cursor: pointer;
            justify-content: center;
            gap: 11px;
            padding: 0
        }

        a:hover {
            color: #e65a13
        }

        .btn {
            padding: 0 24px;
            height: 51px;
            border-radius: 7px;
            background: #123966;
            color: white
        }

        .btn:hover {
            background: #20518a;
            color: white
        }

        .outline {
            background: white;
            border: 1px solid #abc0d5;
            color: #143961
        }

        header .btn {
            height: 42px;
            font-size: 14px
        }

        main {
            text-align: center;
            flex: 1;
            grid-template-columns: minmax(0, 1fr);
            display: grid;
            place-items: center;
            padding: 40px 0 56px;
            background: radial-gradient(ellipse at center, #fff 28%, transparent 85%), radial-gradient(#dce5ee .9px, transparent 1px) 0 0/19px 19px, #f7fafd
        }

        section {
            width: 100%
        }

        svg {
            display: block;
            margin: auto;
            width: min(900px, 100%)
        }

        h1 {
            font-size: clamp(34px, 4vw, 58px);
            letter-spacing: -.045em;
            margin: 13px 0
        }

        p {
            color: #566a80;
            line-height: 1.65;
            font-size: 17px;
            margin: 0 auto 30px;
            width: 90%;
            max-width: 465px
        }

        .actions {
            justify-content: center;
            gap: 14px
        }

        span {
            font-size: 21px;
            font-weight: 400
        }

        footer {
            height: 65px;
            font-size: 13px;
            color: #627389;
            border-top: 1px solid #e1e7ee
        }

        @media(max-width:650px) {
            nav {
                gap: 16px
            }

            nav a:first-child,
            footer div {
                display: none
            }

            header {
                height: 68px;
                padding: 0 5%
            }

            b {
                font-size: 32px
            }

            b:before {
                height: 23px
            }

            header .btn {
                padding: 0 12px;
                height: 38px
            }

            a {
                font-size: 14px
            }

            .actions {
                flex-direction: column;
                gap: 11px
            }

            .actions a {
                width: 80%;
                max-width: 315px
            }

            svg {
                width: 126%;
                margin-left: -13%
            }

            section {
                overflow: hidden
            }

            p {
                font-size: 16px;
                max-width: 330px
            }

            footer {
                justify-content: center
            }
        }
    </style>
</head>

<body>
    <header>
        <a href="<?= $home ?>" aria-label="Shree Balaji Corporation Home"><img src="<?= $home ?>images/logo.svg" alt="Shree Balaji Corporation" style="height: 46px; width: auto; display: block;"></a>
        <nav>
            <a href="<?= $home ?>">Home</a>
            <a href="<?= $products ?>">Products</a>
            <a href="<?= $contact ?>" class="btn">Contact Us <span>↗</span></a>
        </nav>
    </header>
    <main>
        <section>
            <svg viewBox="0 0 900 280" role="img" aria-label="404 with an orange thread spool in place of the zero">
                <defs>
                    <linearGradient id="blue" x2=".25" y2="1">
                        <stop stop-color="#23528a" />
                        <stop offset="1" stop-color="#0c2c55" />
                    </linearGradient>
                    <linearGradient id="orange">
                        <stop stop-color="#d74a08" />
                        <stop offset=".22" stop-color="#ff7519" />
                        <stop offset=".47" stop-color="#ffa343" />
                        <stop offset=".8" stop-color="#ff7114" />
                        <stop offset="1" stop-color="#d94405" />
                    </linearGradient>
                    <pattern id="yarn" width="122" height="14" patternUnits="userSpaceOnUse">
                        <path stroke="#ad3205" opacity=".4" fill="none"
                            d="M0 0Q60 19 122 0M0 -7Q60 12 122 -7M0 7Q60 26 122 7" />
                        <path stroke="#ffce80" opacity=".6" fill="none" d="M0 2Q60 21 122 2M0 -5Q60 14 122 -5" />
                    </pattern>
                    <path id="four" fill="url(#blue)" fill-rule="evenodd"
                        d="M0 159L86 42H148V155H174V196H148V237H97V196H0ZM49 155H98V87Z" />
                    <filter id="blur">
                        <feGaussianBlur stdDeviation="6" />
                    </filter>
                </defs>
                <ellipse cx="450" cy="241" rx="275" ry="8" fill="#183967" opacity=".16" filter="url(#blur)" />
                <path d="M0 165C135 163 85 64 45 118S187 238 291 202L446 182" fill="none" stroke="#f77721"
                    stroke-width="4" />
                <use href="#four" x="161" />
                <use href="#four" x="565" />
                <g transform="translate(450 141) rotate(12)">
                    <rect x="-74" y="76" width="148" height="24" rx="10" fill="#122f57" />
                    <rect x="-61" y="-84" width="122" height="171" rx="9" fill="url(#orange)" />
                    <rect x="-61" y="-84" width="122" height="171" rx="9" fill="url(#yarn)" />
                    <g stroke="#ffb05a" stroke-width="2" opacity=".7">
                        <path d="M-60 -68L60 3M-60 -64L60 7M-60 59L60 -27M-60 64L60 -22M-60 29L59 72" />
                    </g>
                    <rect x="-74" y="-101" width="148" height="24" rx="10" fill="url(#blue)" />
                    <ellipse cy="-97" rx="71" ry="11" fill="#416c9b" />
                    <ellipse cy="-97" rx="24" ry="6" fill="#0a274b" />
                </g>
                <path d="M426 188C554 254 775 265 792 189C802 132 721 167 774 205Q821 233 866 138" fill="none"
                    stroke="#fa751d" stroke-width="4" stroke-linecap="round" />
                <g transform="translate(865 137) rotate(34)">
                    <path d="M0 -15Q-13 -14 0 115Q13 -14 0 -15Z" fill="#617b98" />
                    <ellipse rx="2.2" ry="9" fill="white" />
                </g>
                <path d="M355 58l-12 -13m27 5l-3 -20m-18 46l-19 -3" stroke="#ff791e" stroke-width="5"
                    stroke-linecap="round" />
            </svg>
            <h1>Page not found</h1>
            <p>The page you’re looking for may have moved or no longer exists.</p>
            <div class="actions"><a href="<?= $home ?>" class="btn"><span>←</span> Back to Home</a><a
                    href="<?= $products ?>" class="btn outline">View Products <span>→</span></a></div>
        </section>
    </main>
    <footer>© SBC. All rights reserved.<div>Bag Closing Machines &amp; Accessories</div>
    </footer>
</body>

</html>