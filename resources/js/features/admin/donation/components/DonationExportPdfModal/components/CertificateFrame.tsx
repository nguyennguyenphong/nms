import { Box } from '@mantine/core';
import type { ReactNode } from 'react';

export default function CertificateFrame({ children }: { children: ReactNode }) {
    return (
        <Box
            p={4}
            style={{
                backgroundColor: '#ffffff',
                border: '3px solid #111827',
                height: '100%',
                fontFamily: "'Times New Roman', Times, serif",
            }}
        >
            <Box
                style={{
                    border: '1px solid #111827',
                    backgroundColor: '#ffffff',
                    height: '100%',
                    fontFamily: "'Times New Roman', Times, serif",
                }}
            >
                {children}
            </Box>
        </Box>
    );
}
