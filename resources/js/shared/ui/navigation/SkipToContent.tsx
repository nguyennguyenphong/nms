interface SkipToContentProps {
    targetId?: string;
    label?: string;
}

export default function SkipToContent({
    targetId = 'main-content',
    label = 'Chuyển đến nội dung chính',
}: SkipToContentProps) {
    return (
        <a href={`#${targetId}`} className="skip-to-content-link">
            {label}
        </a>
    );
}
