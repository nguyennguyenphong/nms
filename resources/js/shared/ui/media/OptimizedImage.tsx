import type { ImgHTMLAttributes } from 'react';

interface OptimizedImageProps extends Omit<ImgHTMLAttributes<HTMLImageElement>, 'src' | 'alt' | 'width' | 'height'> {
    src: string;
    alt: string;
    width: number;
    height: number;
    webpSrcSet?: string;
    loading?: 'eager' | 'lazy';
    priority?: boolean;
}

export default function OptimizedImage({
    src,
    alt,
    width,
    height,
    webpSrcSet,
    loading,
    priority = false,
    ...props
}: OptimizedImageProps) {
    const imageLoading = loading ?? (priority ? 'eager' : 'lazy');

    return (
        <picture>
            {webpSrcSet && (
                <source
                    type="image/webp"
                    srcSet={webpSrcSet}
                    sizes={props.sizes}
                />
            )}
            <img
                {...props}
                src={src}
                alt={alt}
                width={width}
                height={height}
                loading={imageLoading}
                decoding="async"
                fetchPriority={priority ? 'high' : 'auto'}
            />
        </picture>
    );
}
