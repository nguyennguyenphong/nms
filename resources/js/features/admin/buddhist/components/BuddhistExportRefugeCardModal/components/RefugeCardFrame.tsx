import { Box } from '@mantine/core';
import type { ReactNode } from 'react';

export default function RefugeCardFrame({ children }: { children: ReactNode }) {
    return (
        <Box
            p={6}
            style={{
                backgroundColor: '#fde8b2',
                border: '3px solid #991b1b',
                aspectRatio: '1024 / 722',
                width: '100%',
                fontFamily: "'Times New Roman', Times, serif",
            }}
        >
            <Box
                style={{
                    border: '1.5px solid #c99a49',
                    backgroundColor: '#fef5da',
                    height: '100%',
                    fontFamily: "'Times New Roman', Times, serif",
                }}
            >
                {children}
            </Box>
        </Box>
    );
}
