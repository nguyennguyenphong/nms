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

const SHOW_DELAY_MS = 180;

export default function InertiaLoadingProvider({
    children,
}: InertiaLoadingProviderProps) {
    const [loading, setLoading] = useState(false);
    const [activeButtonId, setActiveButtonId] = useState<string | null>(null);
    const pendingButtonId = useRef<string | null>(null);

    useEffect(() => {
        document.getElementById('initial-page-loader')?.remove();

        let activeVisits = 0;
        const trackedVisits = new WeakSet<object>();
        let showTimer: ReturnType<typeof setTimeout> | null = null;

        const clearShowTimer = () => {
            if (showTimer !== null) {
                clearTimeout(showTimer);
                showTimer = null;
            }
        };

        const getButtonId = (target: EventTarget | null) => {
            if (!(target instanceof Element)) {
                return null;
            }

            return (
                target.closest<HTMLElement>('[data-inertia-button-id]')?.dataset
                    .inertiaButtonId ?? null
            );
        };

        const isBackgroundVisit = (visit: {
            async?: boolean;
            prefetch?: boolean;
            showProgress?: boolean;
            only?: string[];
        }): boolean => {
            if (visit.async || visit.prefetch || visit.showProgress === false) {
                return true;
            }

            return (
                Array.isArray(visit.only) &&
                visit.only.length > 0 &&
                pendingButtonId.current === null
            );
        };

        const handleClick = (event: MouseEvent) => {
            pendingButtonId.current = getButtonId(event.target);
        };

        const handleSubmit = (event: SubmitEvent) => {
            pendingButtonId.current = getButtonId(event.submitter);
        };

        const removeStartListener = router.on('start', (event) => {
            const visit = event.detail.visit;
            if (isBackgroundVisit(visit)) {
                pendingButtonId.current = null;
                return;
            }

            trackedVisits.add(visit);
            activeVisits += 1;
            setActiveButtonId(pendingButtonId.current);
            pendingButtonId.current = null;

            clearShowTimer();
            showTimer = setTimeout(() => {
                if (activeVisits > 0) {
                    setLoading(true);
                }
            }, SHOW_DELAY_MS);
        });

        const removeFinishListener = router.on('finish', (event) => {
            const visit = event.detail.visit;
            if (trackedVisits.delete(visit)) {
                activeVisits = Math.max(0, activeVisits - 1);
            }

            if (activeVisits === 0) {
                clearShowTimer();
                setLoading(false);
                setActiveButtonId(null);
            }
        });

        const handlePageShow = () => {
            activeVisits = 0;
            clearShowTimer();
            setLoading(false);
            setActiveButtonId(null);
        };

        document.addEventListener('click', handleClick, true);
        document.addEventListener('submit', handleSubmit, true);
        window.addEventListener('pageshow', handlePageShow);

        return () => {
            clearShowTimer();
            removeStartListener();
            removeFinishListener();
            document.removeEventListener('click', handleClick, true);
            document.removeEventListener('submit', handleSubmit, true);
            window.removeEventListener('pageshow', handlePageShow);
        };
    }, []);

    return (
        <InertiaLoadingButtonContext.Provider value={activeButtonId}>
            {children}
            {loading && <LoadingOverlay />}
        </InertiaLoadingButtonContext.Provider>
    );
}
