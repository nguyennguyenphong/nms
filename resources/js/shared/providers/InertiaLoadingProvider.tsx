import { router } from '@inertiajs/react';
import {
    createContext,
    useEffect,
    useRef,
    useState,
    type ReactNode,
} from 'react';
import LoadingOverlay from '@/shared/ui/feedback/LoadingOverley';

export const InertiaLoadingButtonContext = createContext<string | null>(null);

interface InertiaLoadingProviderProps {
    children: ReactNode;
}

export default function InertiaLoadingProvider({
    children,
}: InertiaLoadingProviderProps) {
    const [loading, setLoading] = useState(
        () => typeof document !== 'undefined' && document.readyState !== 'complete',
    );
    const [activeButtonId, setActiveButtonId] = useState<string | null>(null);
    const pendingButtonId = useRef<string | null>(null);

    useEffect(() => {
        document.getElementById('initial-page-loader')?.remove();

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

        const handleBeforeUnload = () => {
            setLoading(true);
        };

        const handlePageShow = () => {
            if (activeVisits === 0) {
                setLoading(false);
            }
        };

        document.addEventListener('click', handleClick, true);
        document.addEventListener('submit', handleSubmit, true);
        window.addEventListener('beforeunload', handleBeforeUnload);
        window.addEventListener('pageshow', handlePageShow);

        if (!initialDocumentLoaded) {
            window.addEventListener('load', handleDocumentLoad, { once: true });
        }

        return () => {
            removeStartListener();
            removeFinishListener();
            document.removeEventListener('click', handleClick, true);
            document.removeEventListener('submit', handleSubmit, true);
            window.removeEventListener('beforeunload', handleBeforeUnload);
            window.removeEventListener('pageshow', handlePageShow);
            window.removeEventListener('load', handleDocumentLoad);
        };
    }, []);

    return (
        <InertiaLoadingButtonContext.Provider value={activeButtonId}>
            {children}
            {loading && (
                <LoadingOverlay />
            )}
        </InertiaLoadingButtonContext.Provider>
    );
}
