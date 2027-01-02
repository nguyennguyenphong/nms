import {
    Component,
    Suspense,
    lazy,
    type ErrorInfo,
    type ReactNode,
} from 'react';

const DefaultErrorFallback = lazy(
    () => import('@/shared/ui/feedback/ErrorBoundaryFallback'),
);

interface AppErrorBoundaryProps {
    children: ReactNode;
    fallback?: ReactNode;
    onError?: (error: Error, errorInfo: ErrorInfo) => void;
}

interface AppErrorBoundaryState {
    error: Error | null;
}

export class AppErrorBoundary extends Component<
    AppErrorBoundaryProps,
    AppErrorBoundaryState
> {
    override state: AppErrorBoundaryState = {
        error: null,
    };

    static getDerivedStateFromError(error: Error): AppErrorBoundaryState {
        return { error };
    }

    override componentDidCatch(error: Error, errorInfo: ErrorInfo): void {
        this.props.onError?.(error, errorInfo);
    }

    private handleReset = (): void => {
        this.setState({ error: null });
    };

    override render(): ReactNode {
        if (this.state.error) {
            if (this.props.fallback !== undefined) {
                return this.props.fallback;
            }

            return (
                <Suspense
                    fallback={
                        <div className="rounded-lg border p-4 text-sm">
                            <button
                                type="button"
                                className="underline"
                                onClick={this.handleReset}
                            >
                                Retry
                            </button>
                        </div>
                    }
                >
                    <DefaultErrorFallback
                        error={this.state.error}
                        onReset={this.handleReset}
                    />
                </Suspense>
            );
        }

        return this.props.children;
    }
}

export default AppErrorBoundary;
