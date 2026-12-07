import type { BaseErrorPageProps } from '@/features/errors/components/ErrorPageLayout';

interface BuddhistErrorArtworkProps {
    status: BaseErrorPageProps['status'];
}

export default function BuddhistErrorArtwork({ status }: BuddhistErrorArtworkProps) {
    return (
        <div
            className="relative mx-auto flex h-40 w-52 items-center justify-center select-none"
            aria-hidden="true"
        >
            <div className="animate-halo-breathe pointer-events-none absolute inset-4 rounded-full bg-[#C69C53]/12 blur-2xl dark:bg-[#C69C53]/10" />
            {renderArtwork(status)}
        </div>
    );
}

function renderArtwork(status: BaseErrorPageProps['status']) {
    switch (status) {
        case 401:
            return <VietnameseTempleGateSvg />;
        case 403:
            return <LotusDharmaWheelSvg />;
        case 404:
            return <VietnameseLotusSvg />;
        case 405:
            return <VietnameseTempleBellSvg />;
        case 429:
            return <BronzeIncenseCenserSvg />;
        case 500:
            return <CeladonKintsugiBowlSvg />;
    }
}

/** 401: Cổng Tam Quan mái đao cong Việt Nam */
function VietnameseTempleGateSvg() {
    return (
        <svg viewBox="0 0 220 160" className="relative h-full w-full" fill="none">
            <circle
                cx="110"
                cy="84"
                r="62"
                className="animate-halo-breathe origin-center stroke-[#C69C53]/35"
                strokeWidth="1"
                strokeDasharray="3 5"
            />
            {/* Mái thượng cong đầu đao */}
            <path
                d="M44 46 Q110 34 176 46 Q164 52 156 54 H64 Q56 52 44 46 Z"
                className="fill-[#8B5E34]/90 stroke-[#6B4423] dark:fill-[#B0834F]/85 dark:stroke-[#D9B37C]"
                strokeWidth="1.5"
                strokeLinejoin="round"
            />
            {/* Mái hạ cong đầu đao */}
            <path
                d="M26 66 Q110 52 194 66 Q180 73 170 75 H50 Q40 73 26 66 Z"
                className="fill-[#744C28]/90 stroke-[#5A391C] dark:fill-[#9C703E]/85 dark:stroke-[#D9B37C]"
                strokeWidth="1.5"
                strokeLinejoin="round"
            />
            {/* Bảo châu trên đỉnh mái */}
            <circle cx="110" cy="30" r="4" className="fill-[#C69C53]" />
            <path d="M110 22 V26" className="stroke-[#C69C53]" strokeWidth="1.5" strokeLinecap="round" />
            {/* Cột gỗ lim */}
            <rect x="62" y="75" width="7" height="58" rx="1.5" className="fill-[#6B4423] dark:fill-[#9C703E]" />
            <rect x="151" y="75" width="7" height="58" rx="1.5" className="fill-[#6B4423] dark:fill-[#9C703E]" />
            {/* Cổng vòm */}
            <path
                d="M84 133 V95 C84 82 136 82 136 95 V133"
                className="fill-[#FAF5EA] stroke-[#8B5E34] dark:fill-[#1F1B16] dark:stroke-[#C69C53]"
                strokeWidth="2"
            />
            {/* Đèn lồng treo nhẹ */}
            <g className="animate-bell-sway" style={{ transformOrigin: '110px 85px' }}>
                <line x1="110" y1="85" x2="110" y2="95" className="stroke-[#8B5E34] dark:stroke-[#C69C53]" strokeWidth="1.2" />
                <ellipse cx="110" cy="103" rx="8" ry="10" className="fill-[#C69C53]/25 stroke-[#B6863E]" strokeWidth="1.5" />
                <circle cx="110" cy="103" r="3" className="animate-pulse fill-[#D4A44C]" />
            </g>
            {/* Bậc thềm đá */}
            <path d="M40 133 H180" className="stroke-[#8B5E34]/60 dark:stroke-[#C69C53]/45" strokeWidth="2.5" strokeLinecap="round" />
            <path d="M32 138 H188" className="stroke-[#8B5E34]/35 dark:stroke-[#C69C53]/25" strokeWidth="1.5" strokeLinecap="round" />
        </svg>
    );
}

/** 403: Pháp Luân viền cánh sen trang nghiêm */
function LotusDharmaWheelSvg() {
    return (
        <svg viewBox="0 0 220 160" className="relative h-full w-full" fill="none">
            <circle
                cx="110"
                cy="80"
                r="60"
                className="animate-halo-breathe origin-center stroke-[#C69C53]/35"
                strokeWidth="1"
                strokeDasharray="3 5"
            />
            <g className="animate-dharma-spin" style={{ transformOrigin: '110px 80px' }}>
                <circle cx="110" cy="80" r="44" className="stroke-[#9E6B3B] dark:stroke-[#D4A85E]" strokeWidth="2.5" />
                <circle cx="110" cy="80" r="38" className="stroke-[#C69C53]/55" strokeWidth="1" />
                <circle cx="110" cy="80" r="13" className="fill-[#C69C53]/20 stroke-[#9E6B3B] dark:stroke-[#D4A85E]" strokeWidth="2" />
                {[0, 45, 90, 135, 180, 225, 270, 315].map((deg) => (
                    <g key={deg} transform={`rotate(${deg} 110 80)`}>
                        <line x1="110" y1="67" x2="110" y2="36" className="stroke-[#9E6B3B] dark:stroke-[#D4A85E]" strokeWidth="2" strokeLinecap="round" />
                        <circle cx="110" cy="31" r="2.2" className="fill-[#C69C53]" />
                    </g>
                ))}
            </g>
            <circle cx="110" cy="80" r="4.5" className="fill-[#8B5E34] dark:fill-[#E2BE78]" />
        </svg>
    );
}

/** 404: Đóa Hoa Sen thanh tịnh trên mặt nước */
function VietnameseLotusSvg() {
    return (
        <svg viewBox="0 0 220 160" className="relative h-full w-full" fill="none">
            <ellipse cx="110" cy="126" rx="70" ry="9" className="animate-halo-breathe origin-center stroke-[#4A7B6F]/35" strokeWidth="1.2" />
            <ellipse cx="110" cy="126" rx="46" ry="5.5" className="stroke-[#4A7B6F]/50" strokeWidth="1.2" />
            <g className="animate-lotus-float">
                {/* Cánh giữa */}
                <path
                    d="M110 34 C124 54 124 88 110 108 C96 88 96 54 110 34 Z"
                    className="fill-[#F2D5D7]/90 stroke-[#B56E73] dark:fill-[#9C5C62]/45 dark:stroke-[#DFA5A9]"
                    strokeWidth="1.6"
                />
                {/* Hai cánh kế */}
                <path
                    d="M110 108 C90 96 76 70 80 48 C96 60 105 84 110 108 Z"
                    className="fill-[#EBC4C7]/85 stroke-[#B56E73] dark:fill-[#8A4E54]/45 dark:stroke-[#DFA5A9]"
                    strokeWidth="1.6"
                />
                <path
                    d="M110 108 C130 96 144 70 140 48 C124 60 115 84 110 108 Z"
                    className="fill-[#EBC4C7]/85 stroke-[#B56E73] dark:fill-[#8A4E54]/45 dark:stroke-[#DFA5A9]"
                    strokeWidth="1.6"
                />
                {/* Hai cánh ngoài */}
                <path
                    d="M110 110 C80 106 58 88 54 68 C74 72 94 90 110 110 Z"
                    className="fill-[#F7E3E5]/85 stroke-[#B56E73] dark:fill-[#764248]/40 dark:stroke-[#DFA5A9]"
                    strokeWidth="1.5"
                />
                <path
                    d="M110 110 C140 106 162 88 166 68 C146 72 126 90 110 110 Z"
                    className="fill-[#F7E3E5]/85 stroke-[#B56E73] dark:fill-[#764248]/40 dark:stroke-[#DFA5A9]"
                    strokeWidth="1.5"
                />
                {/* Nhụy vàng */}
                <circle cx="110" cy="86" r="3" className="fill-[#C69C53]" />
            </g>
            {/* Lá sen */}
            <path d="M68 115 Q110 123 152 115" className="stroke-[#4A7B6F]/75" strokeWidth="2.5" strokeLinecap="round" />
        </svg>
    );
}

/** 405: Đại Hồng Chung chùa Việt */
function VietnameseTempleBellSvg() {
    return (
        <svg viewBox="0 0 220 160" className="relative h-full w-full" fill="none">
            {/* Xà ngang gỗ */}
            <path d="M44 32 H176" className="stroke-[#6B4423] dark:stroke-[#B0834F]" strokeWidth="3.5" strokeLinecap="round" />
            <path d="M60 32 L54 44 M160 32 L166 44" className="stroke-[#6B4423]/70 dark:stroke-[#B0834F]/70" strokeWidth="2" strokeLinecap="round" />
            <g className="animate-bell-sway" style={{ transformOrigin: '110px 32px' }}>
                <line x1="110" y1="32" x2="110" y2="46" className="stroke-[#8B5E34] dark:stroke-[#C69C53]" strokeWidth="2.5" />
                <path d="M102 46 C102 39 118 39 118 46" className="stroke-[#9E6B3B] dark:stroke-[#D4A85E]" strokeWidth="2.5" />
                <path
                    d="M80 68 C80 50 140 50 140 68 L150 114 C151 119 148 122 143 122 H77 C72 122 69 119 70 114 L80 68 Z"
                    className="fill-[#C69C53]/15 stroke-[#8B5E34] dark:fill-[#C69C53]/15 dark:stroke-[#D4A85E]"
                    strokeWidth="2"
                />
                <line x1="77" y1="86" x2="143" y2="86" className="stroke-[#C69C53]/65" strokeWidth="1.5" />
                <line x1="73" y1="104" x2="147" y2="104" className="stroke-[#C69C53]/65" strokeWidth="1.5" />
                <circle cx="110" cy="128" r="4.5" className="fill-[#C69C53]" />
            </g>
            {/* Sóng ngân nhẹ */}
            <path d="M52 84 C45 92 45 102 52 110" className="animate-pulse stroke-[#C69C53]/55" strokeWidth="1.5" strokeLinecap="round" />
            <path d="M168 84 C175 92 175 102 168 110" className="animate-pulse stroke-[#C69C53]/55" strokeWidth="1.5" strokeLinecap="round" />
        </svg>
    );
}

/** 429: Lư Trầm Hương đồng cổ */
function BronzeIncenseCenserSvg() {
    return (
        <svg viewBox="0 0 220 160" className="relative h-full w-full" fill="none">
            <g className="animate-incense-rise">
                <path d="M102 64 C95 50 107 42 101 26" className="stroke-[#B0834F]/75" strokeWidth="1.6" strokeLinecap="round" />
                <path d="M118 62 C125 48 113 38 119 22" className="stroke-[#C69C53]/70" strokeWidth="1.6" strokeLinecap="round" />
            </g>
            <line x1="110" y1="78" x2="110" y2="56" className="stroke-[#6B4423] dark:stroke-[#D4A85E]" strokeWidth="1.8" strokeLinecap="round" />
            <circle cx="110" cy="55" r="2.2" className="animate-pulse fill-[#C97848]" />
            <path
                d="M72 86 C72 116 148 116 148 86 Z"
                className="fill-[#C69C53]/15 stroke-[#8B5E34] dark:fill-[#C69C53]/15 dark:stroke-[#D4A85E]"
                strokeWidth="2"
            />
            <path d="M66 86 H154" className="stroke-[#8B5E34] dark:stroke-[#D4A85E]" strokeWidth="2.5" strokeLinecap="round" />
            <path d="M72 90 C61 86 61 75 72 78" className="stroke-[#8B5E34] dark:stroke-[#D4A85E]" strokeWidth="2" strokeLinecap="round" />
            <path d="M148 90 C159 86 159 75 148 78" className="stroke-[#8B5E34] dark:stroke-[#D4A85E]" strokeWidth="2" strokeLinecap="round" />
            <path d="M88 108 L84 124 M132 108 L136 124 M110 111 V126" className="stroke-[#8B5E34] dark:stroke-[#D4A85E]" strokeWidth="2" strokeLinecap="round" />
            <ellipse cx="110" cy="130" rx="48" ry="4.5" className="fill-[#C69C53]/15" />
        </svg>
    );
}

/** 500: Bát Men Ngọc Kintsugi dát vàng */
function CeladonKintsugiBowlSvg() {
    return (
        <svg viewBox="0 0 220 160" className="relative h-full w-full" fill="none">
            <circle
                cx="110"
                cy="84"
                r="58"
                className="animate-halo-breathe origin-center stroke-[#C69C53]/35"
                strokeWidth="1"
                strokeDasharray="3 5"
            />
            <g className="animate-lotus-float">
                <path
                    d="M60 74 C62 116 158 116 160 74 Z"
                    className="fill-[#4A7B6F]/15 stroke-[#4A7B6F] dark:fill-[#4A7B6F]/25 dark:stroke-[#88B5AA]"
                    strokeWidth="2"
                />
                <ellipse
                    cx="110"
                    cy="74"
                    rx="50"
                    ry="10"
                    className="fill-[#FAF5EA] stroke-[#4A7B6F] dark:fill-[#1F2926] dark:stroke-[#88B5AA]"
                    strokeWidth="2"
                />
                <path d="M94 108 L90 120 H130 L126 108" className="stroke-[#4A7B6F] dark:stroke-[#88B5AA]" strokeWidth="2" strokeLinejoin="round" />
                <path d="M86 82 L101 95 L95 107" className="animate-pulse stroke-[#C69C53]" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
                <path d="M101 95 L122 88 L135 98" className="animate-pulse stroke-[#C69C53]" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round" />
                <circle cx="110" cy="46" r="3.5" className="animate-pulse fill-[#C69C53]" />
            </g>
        </svg>
    );
}
