import { router } from '@inertiajs/react';
import { Loader, Overlay } from '@mantine/core';
import {
    createContext,
    useEffect,
    useLayoutEffect,
    useRef,
    useState,
    type ReactNode,
} from 'react';

export const InertiaLoadingButtonContext = createContext<string | null>(null);

interface InertiaLoadingProviderProps {
    children: ReactNode;
}

export default function InertiaLoadingProvider({
    children,
}: InertiaLoadingProviderProps) {
    const [loading, setLoading] = useState(false);
    const [activeButtonId, setActiveButtonId] = useState<string | null>(null);
    const pendingButtonId = useRef<string | null>(null);

    useLayoutEffect(() => {
        if (document.readyState !== 'complete') {
            setLoading(true);
        }

        document.getElementById('initial-page-loader')?.remove();
    }, []);

    useEffect(() => {
        let initialDocumentLoaded = document.readyState === 'complete';
        let activeVisits = 0;

        const handleDocumentLoad = () => {
            initialDocumentLoaded = true;

            if (activeVisits === 0) {
                setLoading(false);
            }
        };

        const getButtonId = (target: EventTarget | null) => {
            if (!(target instanceof Element)) {
                return null;
            }

            return target
                .closest<HTMLElement>('[data-inertia-button-id]')
                ?.dataset.inertiaButtonId ?? null;
        };

        const handleClick = (event: MouseEvent) => {
            pendingButtonId.current = getButtonId(event.target);
        };

        const handleSubmit = (event: SubmitEvent) => {
            pendingButtonId.current = getButtonId(event.submitter);
        };

        const removeStartListener = router.on('start', () => {
            activeVisits += 1;
            setLoading(true);
            setActiveButtonId(pendingButtonId.current);
            pendingButtonId.current = null;
        });
        const removeFinishListener = router.on('finish', () => {
            activeVisits = Math.max(0, activeVisits - 1);

            if (initialDocumentLoaded && activeVisits === 0) {
                setLoading(false);
            }

            setActiveButtonId(null);
        });

        document.addEventListener('click', handleClick, true);
        document.addEventListener('submit', handleSubmit, true);

        if (initialDocumentLoaded) {
            setLoading(false);
        } else {
            window.addEventListener('load', handleDocumentLoad, { once: true });
        }

        return () => {
            removeStartListener();
            removeFinishListener();
            document.removeEventListener('click', handleClick, true);
            document.removeEventListener('submit', handleSubmit, true);
            window.removeEventListener('load', handleDocumentLoad);
        };
    }, []);

    return (
        <InertiaLoadingButtonContext.Provider value={activeButtonId}>
            {children}
            {loading && (
                <Overlay
                    fixed
                    center
                    zIndex={5000}
                    backgroundOpacity={0.35}
                    blur={2}
                    data-inertia-loading-overlay
                    role="status"
                    aria-label="Đang tải"
                >
                    <Loader size="lg" data-inertia-loading-spinner />
                </Overlay>
            )}
        </InertiaLoadingButtonContext.Provider>
    );
}
