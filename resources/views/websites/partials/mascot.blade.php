@if($animationsEnabled)
    <style>
        .website-mascot {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 500;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
            font-family: Arial, sans-serif;
        }

        .mascot-bubble {
            max-width: 210px;
            background: white;
            color: #1e293b;
            padding: 13px 17px;
            border-radius: 16px 16px 4px 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
            font-size: 13px;
            line-height: 1.5;
            opacity: 0;
            transform: translateY(10px) scale(0.9);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .mascot-bubble.show {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .mascot-bubble strong {
            color: var(--primary-color);
            display: block;
            margin-bottom: 3px;
        }

        .mascot-button {
            width: 78px;
            height: 78px;
            border: none;
            border-radius: 50%;
            background: var(--hero-gradient);
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 7px 25px rgba(0,0,0,0.2);
            transition: transform 0.3s ease;
            animation: mascotFloat 3s ease-in-out infinite;
        }

        .mascot-button:hover {
            transform: scale(1.1);
        }

        .mascot-face {
            width: 59px;
            height: 59px;
            background: #fff7d6;
            border-radius: 50%;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: inset 0 -4px 0 rgba(0,0,0,0.06);
        }

        .mascot-eyes {
            display: flex;
            gap: 13px;
            position: absolute;
            top: 19px;
        }

        .mascot-eye {
            width: 7px;
            height: 10px;
            background: #263238;
            border-radius: 50%;
            animation: mascotBlink 4s infinite;
        }

        .mascot-smile {
            position: absolute;
            top: 31px;
            width: 17px;
            height: 9px;
            border-bottom: 3px solid #263238;
            border-radius: 0 0 50% 50%;
        }

        .mascot-cheek {
            position: absolute;
            top: 32px;
            width: 8px;
            height: 5px;
            border-radius: 50%;
            background: #ffaaaa;
        }

        .mascot-cheek.left {
            left: 8px;
        }

        .mascot-cheek.right {
            right: 8px;
        }

        .mascot-sparkle {
            position: absolute;
            color: white;
            font-size: 17px;
            animation: mascotSparkle 2s ease-in-out infinite;
        }

        .mascot-sparkle.one {
            top: -5px;
            right: 7px;
        }

        .mascot-sparkle.two {
            bottom: 4px;
            left: 1px;
            animation-delay: 0.7s;
        }

        @keyframes mascotFloat {
            0%, 100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-9px);
            }
        }

        @keyframes mascotBlink {
            0%, 42%, 46%, 100% {
                transform: scaleY(1);
            }

            44% {
                transform: scaleY(0.1);
            }
        }

        @keyframes mascotSparkle {
            0%, 100% {
                opacity: 0.5;
                transform: scale(0.8) rotate(0deg);
            }

            50% {
                opacity: 1;
                transform: scale(1.2) rotate(20deg);
            }
        }

        @media (max-width: 600px) {
            .website-mascot {
                right: 14px;
                bottom: 16px;
            }

            .mascot-button {
                width: 65px;
                height: 65px;
            }

            .mascot-face {
                width: 50px;
                height: 50px;
            }

            .mascot-eyes {
                top: 15px;
            }

            .mascot-smile {
                top: 27px;
            }

            .mascot-bubble {
                max-width: 180px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .mascot-button,
            .mascot-eye,
            .mascot-sparkle {
                animation: none !important;
            }

            .mascot-bubble {
                transition: none;
            }
        }
    </style>

    <div class="website-mascot">

        <div class="mascot-bubble" id="mascotBubble">
            <strong>Hello there! 👋</strong>
            Welcome to {{ $website->title }}. We're happy you're here!
        </div>

        <button
            type="button"
            class="mascot-button"
            id="mascotButton"
            aria-label="Show welcome message"
            aria-expanded="false"
        >

            <span class="mascot-face">

                <span class="mascot-eyes">
                    <span class="mascot-eye"></span>
                    <span class="mascot-eye"></span>
                </span>

                <span class="mascot-cheek left"></span>
                <span class="mascot-cheek right"></span>

                <span class="mascot-smile"></span>

            </span>

            <span class="mascot-sparkle one">✦</span>
            <span class="mascot-sparkle two">✧</span>

        </button>

    </div>

    <script>
        (function () {
            const button = document.getElementById('mascotButton');
            const bubble = document.getElementById('mascotBubble');

            if (!button || !bubble) {
                return;
            }

            button.addEventListener('click', function () {
                const isOpen = bubble.classList.toggle('show');

                button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            // Show the welcome message automatically once.
            setTimeout(function () {
                bubble.classList.add('show');
                button.setAttribute('aria-expanded', 'true');

                setTimeout(function () {
                    bubble.classList.remove('show');
                    button.setAttribute('aria-expanded', 'false');
                }, 4500);

            }, 1200);
        })();
    </script>
@endif