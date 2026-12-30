import type { NormalizedAppError, NormalizedErrorKind } from '@/shared/types/api';

interface ErrorWithStatus {
    status?: number;
    statusCode?: number;
    code?: string;
    message?: string;
    errors?: Record<string, string | string[]>;
}

function classifyHttpStatus(status: number): {
    kind: NormalizedErrorKind;
    retryable: boolean;
    defaultMessage: string;
} {
    if (status === 401 || status === 419) {
        return {
            kind: 'authentication',
            retryable: false,
            defaultMessage: 'Phiên đăng nhập đã hết hạn. Vui lòng tải lại trang hoặc đăng nhập lại.',
        };
    }

    if (status === 403) {
        return {
            kind: 'authorization',
            retryable: false,
            defaultMessage: 'Bạn không có quyền thực hiện thao tác này.',
        };
    }

    if (status === 404) {
        return {
            kind: 'not_found',
            retryable: false,
            defaultMessage: 'Không tìm thấy tài nguyên yêu cầu.',
        };
    }

    if (status === 408 || status === 504) {
        return {
            kind: 'timeout',
            retryable: true,
            defaultMessage: 'Yêu cầu hết thời gian phản hồi. Vui lòng thử lại.',
        };
    }

    if (status === 409) {
        return {
            kind: 'conflict',
            retryable: false,
            defaultMessage: 'Dữ liệu đã được cập nhật bởi phiên khác. Vui lòng tải lại trang.',
        };
    }

    if (status === 422) {
        return {
            kind: 'validation',
            retryable: false,
            defaultMessage: 'Dữ liệu gửi lên chưa hợp lệ. Vui lòng kiểm tra lại các trường thông tin.',
        };
    }

    if (status === 429) {
        return {
            kind: 'rate_limit',
            retryable: true,
            defaultMessage: 'Thao tác quá nhanh. Vui lòng đợi ít phút rồi thử lại.',
        };
    }

    if (status >= 500) {
        return {
            kind: 'server',
            retryable: true,
            defaultMessage: 'Hệ thống đang bận hoặc gặp sự cố tạm thời. Vui lòng thử lại sau.',
        };
    }

    return {
        kind: 'business',
        retryable: false,
        defaultMessage: 'Không thể hoàn tất yêu cầu.',
    };
}

function normalizeFieldErrors(
    rawErrors: Record<string, string | string[]> | undefined,
): Record<string, string> | undefined {
    if (!rawErrors) {
        return undefined;
    }

    const normalized: Record<string, string> = {};
    for (const [key, value] of Object.entries(rawErrors)) {
        if (typeof value === 'string' && value.trim() !== '') {
            normalized[key] = value;
        } else if (Array.isArray(value) && typeof value[0] === 'string') {
            normalized[key] = value[0];
        }
    }

    return Object.keys(normalized).length > 0 ? normalized : undefined;
}

export function normalizeAppError(error: unknown): NormalizedAppError {
    if (typeof DOMException !== 'undefined' && error instanceof DOMException) {
        if (error.name === 'TimeoutError') {
            return {
                kind: 'timeout',
                message: 'Yêu cầu hết thời gian phản hồi. Vui lòng thử lại.',
                code: error.name,
                retryable: true,
                cause: error,
            };
        }

        if (error.name === 'AbortError') {
            return {
                kind: 'network',
                message: 'Yêu cầu đã bị hủy.',
                code: error.name,
                retryable: false,
                cause: error,
            };
        }
    }

    if (error instanceof TypeError) {
        const isOffline =
            typeof navigator !== 'undefined' && navigator.onLine === false;
        return {
            kind: 'network',
            message: isOffline
                ? 'Thiết bị đang ngoại tuyến. Vui lòng kiểm tra kết nối mạng.'
                : 'Không thể kết nối tới máy chủ. Vui lòng kiểm tra mạng.',
            retryable: true,
            cause: error,
        };
    }

    if (typeof error === 'object' && error !== null) {
        const candidate = error as ErrorWithStatus;
        const status = candidate.status ?? candidate.statusCode;

        if (typeof status === 'number') {
            const classified = classifyHttpStatus(status);
            return {
                kind: classified.kind,
                status,
                code: candidate.code,
                message:
                    typeof candidate.message === 'string' &&
                    candidate.message.trim() !== ''
                        ? candidate.message
                        : classified.defaultMessage,
                fieldErrors: normalizeFieldErrors(candidate.errors),
                retryable: classified.retryable,
                cause: error,
            };
        }

        if (candidate.errors) {
            return {
                kind: 'validation',
                status: 422,
                message:
                    typeof candidate.message === 'string' &&
                    candidate.message.trim() !== ''
                        ? candidate.message
                        : 'Dữ liệu gửi lên chưa hợp lệ.',
                fieldErrors: normalizeFieldErrors(candidate.errors),
                retryable: false,
                cause: error,
            };
        }
    }

    if (error instanceof Error) {
        return {
            kind: 'unknown',
            message: error.message || 'Đã xảy ra lỗi không mong muốn.',
            retryable: false,
            cause: error,
        };
    }

    return {
        kind: 'unknown',
        message: 'Đã xảy ra lỗi không mong muốn.',
        retryable: false,
        cause: error,
    };
}
