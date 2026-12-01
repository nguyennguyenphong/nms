
import {
    Badge,
    Box,
    Card,
    Container,
    Grid,
    Group,
    Progress,
    RingProgress,
    SimpleGrid,
    Stack,
    Table,
    Text,
    ThemeIcon,
    Title,
    ActionIcon,
    Avatar,
    Menu,
    Button,
    Divider,
    Skeleton,
} from '@mantine/core';

import {
    IconArticle,
    IconArrowDownRight,
    IconArrowRight,
    IconArrowUpRight,
    IconBell,
    IconChartBar,
    IconDots,
    IconEye,
    IconFileText,
    IconMessage,
    IconPlus,
    IconUsers,
} from '@tabler/icons-react';

import { Head, Link } from '@inertiajs/react';

interface DashboardStats {
    totalArticles: number;
    publishedArticles: number;
    draftArticles: number;
    totalViews: number;
    totalUsers: number;
    totalComments: number;
}

interface RecentArticle {
    id: number;
    title: string;
    category: string;
    author: string;
    status: 'published' | 'draft' | 'pending';
    views: number;
    createdAt: string;
}

interface DashboardProps {
    stats?: DashboardStats;
    recentArticles?: RecentArticle[];
}

const defaultStats: DashboardStats = {
    totalArticles: 1248,
    publishedArticles: 1086,
    draftArticles: 112,
    totalViews: 84520,
    totalUsers: 3250,
    totalComments: 1842,
};

const defaultArticles: RecentArticle[] = [
    {
        id: 1,
        title: 'New product announcement for the upcoming season',
        category: 'Technology',
        author: 'Nguyen Van A',
        status: 'published',
        views: 2450,
        createdAt: '01/12/2026',
    },
    {
        id: 2,
        title: 'Company announces new strategic partnership',
        category: 'Business',
        author: 'Tran Thi B',
        status: 'published',
        views: 1820,
        createdAt: '30/11/2026',
    },
    {
        id: 3,
        title: 'The future of artificial intelligence in Vietnam',
        category: 'Technology',
        author: 'Le Van C',
        status: 'pending',
        views: 0,
        createdAt: '30/11/2026',
    },
    {
        id: 4,
        title: 'Monthly industry analysis and market insights',
        category: 'Economy',
        author: 'Pham Thi D',
        status: 'draft',
        views: 0,
        createdAt: '29/11/2026',
    },
];

const statistics = [
    {
        key: 'articles',
        label: 'Total articles',
        icon: IconArticle,
        color: 'blue',
        value: (stats: DashboardStats) =>
            stats.totalArticles.toLocaleString('en-US'),
        change: '+12.8%',
        positive: true,
    },
    {
        key: 'views',
        label: 'Total views',
        icon: IconEye,
        color: 'violet',
        value: (stats: DashboardStats) =>
            stats.totalViews.toLocaleString('en-US'),
        change: '+18.2%',
        positive: true,
    },
    {
        key: 'users',
        label: 'Total users',
        icon: IconUsers,
        color: 'teal',
        value: (stats: DashboardStats) =>
            stats.totalUsers.toLocaleString('en-US'),
        change: '+8.4%',
        positive: true,
    },
    {
        key: 'comments',
        label: 'Total comments',
        icon: IconMessage,
        color: 'orange',
        value: (stats: DashboardStats) =>
            stats.totalComments.toLocaleString('en-US'),
        change: '-2.4%',
        positive: false,
    },
];

function getStatus(status: RecentArticle['status']) {
    const statuses = {
        published: {
            label: 'Published',
            color: 'green',
        },
        draft: {
            label: 'Draft',
            color: 'gray',
        },
        pending: {
            label: 'Pending',
            color: 'yellow',
        },
    };

    return statuses[status];
}

function StatCard({
    label,
    value,
    icon: Icon,
    color,
    change,
    positive,
}: {
    label: string;
    value: string;
    icon: typeof IconArticle;
    color: string;
    change: string;
    positive: boolean;
}) {
    return (
        <Card withBorder radius="md" padding="lg">
            <Group justify="space-between" align="flex-start">
                <Stack gap={6}>
                    <Text size="sm" c="dimmed" fw={500}>
                        {label}
                    </Text>

                    <Title order={2} fw={700}>
                        {value}
                    </Title>
                </Stack>

                <ThemeIcon
                    size={44}
                    radius="md"
                    variant="light"
                    color={color}
                >
                    <Icon size={22} stroke={1.7} />
                </ThemeIcon>
            </Group>

            <Group gap={6} mt="lg">
                <Group gap={4}>
                    {positive ? (
                        <IconArrowUpRight size={16} color="var(--mantine-color-green-6)" />
                    ) : (
                        <IconArrowDownRight size={16} color="var(--mantine-color-red-6)" />
                    )}

                    <Text
                        size="xs"
                        fw={600}
                        c={positive ? 'green' : 'red'}
                    >
                        {change}
                    </Text>
                </Group>

                <Text size="xs" c="dimmed">
                    compared to last month
                </Text>
            </Group>
        </Card>
    );
}

function ArticleStatusCard({
    stats,
}: {
    stats: DashboardStats;
}) {
    const publishedPercentage =
        stats.totalArticles > 0
            ? (stats.publishedArticles / stats.totalArticles) * 100
            : 0;

    const draftPercentage =
        stats.totalArticles > 0
            ? (stats.draftArticles / stats.totalArticles) * 100
            : 0;

    return (
        <Card withBorder radius="md" padding="lg" h="100%">
            <Stack gap="md">
                <Group justify="space-between">
                    <Title order={4}>Article overview</Title>

                    <ActionIcon variant="subtle" color="gray">
                        <IconDots size={18} />
                    </ActionIcon>
                </Group>

                <Group justify="center" py="md">
                    <RingProgress
                        size={160}
                        thickness={14}
                        roundCaps
                        sections={[
                            {
                                value: publishedPercentage,
                                color: 'blue',
                            },
                            {
                                value: draftPercentage,
                                color: 'orange',
                            },
                        ]}
                        label={
                            <Stack gap={0} align="center">
                                <Title order={2}>
                                    {stats.totalArticles.toLocaleString('en-US')}
                                </Title>

                                <Text size="xs" c="dimmed">
                                    Total articles
                                </Text>
                            </Stack>
                        }
                    />
                </Group>

                <Stack gap="sm">
                    <Group justify="space-between">
                        <Group gap="xs">
                            <Box
                                w={10}
                                h={10}
                                bg="blue"
                                style={{ borderRadius: 3 }}
                            />

                            <Text size="sm">Published</Text>
                        </Group>

                        <Text size="sm" fw={600}>
                            {stats.publishedArticles.toLocaleString('en-US')}
                        </Text>
                    </Group>

                    <Progress
                        value={publishedPercentage}
                        color="blue"
                        size="sm"
                        radius="xl"
                    />

                    <Group justify="space-between">
                        <Group gap="xs">
                            <Box
                                w={10}
                                h={10}
                                bg="orange"
                                style={{ borderRadius: 3 }}
                            />

                            <Text size="sm">Draft</Text>
                        </Group>

                        <Text size="sm" fw={600}>
                            {stats.draftArticles.toLocaleString('en-US')}
                        </Text>
                    </Group>

                    <Progress
                        value={draftPercentage}
                        color="orange"
                        size="sm"
                        radius="xl"
                    />
                </Stack>
            </Stack>
        </Card>
    );
}

function RecentArticles({
    articles,
}: {
    articles: RecentArticle[];
}) {
    return (
        <Card withBorder radius="md" padding={0}>
            <Group
                justify="space-between"
                p="lg"
            >
                <Box>
                    <Title order={4}>Recent articles</Title>

                    <Text size="xs" c="dimmed" mt={4}>
                        Latest content published or updated
                    </Text>
                </Box>

                <Button
                    component={Link}
                    href="/admin/articles"
                    variant="subtle"
                    size="xs"
                    rightSection={<IconArrowRight size={14} />}
                >
                    View all
                </Button>
            </Group>

            <Divider />

            <Box style={{ overflowX: 'auto' }}>
                <Table
                    verticalSpacing="md"
                    horizontalSpacing="lg"
                    highlightOnHover
                    miw={680}
                >
                    <Table.Thead>
                        <Table.Tr>
                            <Table.Th>Article</Table.Th>
                            <Table.Th>Author</Table.Th>
                            <Table.Th>Status</Table.Th>
                            <Table.Th>Views</Table.Th>
                            <Table.Th>Date</Table.Th>
                        </Table.Tr>
                    </Table.Thead>

                    <Table.Tbody>
                        {articles.map((article) => {
                            const status = getStatus(article.status);

                            return (
                                <Table.Tr key={article.id}>
                                    <Table.Td>
                                        <Stack gap={4}>
                                            <Text
                                                size="sm"
                                                fw={600}
                                                lineClamp={1}
                                            >
                                                {article.title}
                                            </Text>

                                            <Text size="xs" c="dimmed">
                                                {article.category}
                                            </Text>
                                        </Stack>
                                    </Table.Td>

                                    <Table.Td>
                                        <Text size="sm">
                                            {article.author}
                                        </Text>
                                    </Table.Td>

                                    <Table.Td>
                                        <Badge
                                            color={status.color}
                                            variant="light"
                                        >
                                            {status.label}
                                        </Badge>
                                    </Table.Td>

                                    <Table.Td>
                                        <Text size="sm">
                                            {article.views.toLocaleString('en-US')}
                                        </Text>
                                    </Table.Td>

                                    <Table.Td>
                                        <Text size="xs" c="dimmed">
                                            {article.createdAt}
                                        </Text>
                                    </Table.Td>
                                </Table.Tr>
                            );
                        })}
                    </Table.Tbody>
                </Table>
            </Box>

            {articles.length === 0 && (
                <Text c="dimmed" ta="center" py="xl" size="sm">
                    No articles available.
                </Text>
            )}
        </Card>
    );
}

function ActivityOverview({
    stats,
}: {
    stats: DashboardStats;
}) {
    const activities = [
        {
            label: 'Published articles',
            value: stats.publishedArticles,
            color: 'blue',
            icon: IconFileText,
        },
        {
            label: 'Draft articles',
            value: stats.draftArticles,
            color: 'orange',
            icon: IconArticle,
        },
        {
            label: 'User accounts',
            value: stats.totalUsers,
            color: 'teal',
            icon: IconUsers,
        },
    ];

    return (
        <Card withBorder radius="md" padding="lg">
            <Title order={4} mb="lg">
                Content activity
            </Title>

            <Stack gap="lg">
                {activities.map((activity) => (
                    <Group key={activity.label} justify="space-between">
                        <Group gap="sm">
                            <ThemeIcon
                                color={activity.color}
                                variant="light"
                                size="lg"
                                radius="md"
                            >
                                <activity.icon size={18} />
                            </ThemeIcon>

                            <Text size="sm">
                                {activity.label}
                            </Text>
                        </Group>

                        <Text size="sm" fw={600}>
                            {activity.value.toLocaleString('en-US')}
                        </Text>
                    </Group>
                ))}
            </Stack>
        </Card>
    );
}

export default function Dashboard({
    stats = defaultStats,
    recentArticles = defaultArticles,
}: DashboardProps) {
    return (
        <>
            <Head title="Dashboard" />

            <Container size="xl" py="lg">
                <Stack gap="xl">
                    <Group justify="space-between" align="center">
                        <Box>
                            <Title order={2}>
                                Dashboard
                            </Title>

                            <Text c="dimmed" size="sm" mt={5}>
                                Overview of your news management system.
                            </Text>
                        </Box>

                        <Group gap="sm">
                            <ActionIcon
                                variant="default"
                                size="lg"
                                aria-label="Notifications"
                            >
                                <IconBell size={18} />
                            </ActionIcon>

                            <Button
                                component={Link}
                                href="/admin/articles/create"
                                leftSection={<IconPlus size={16} />}
                            >
                                Create article
                            </Button>
                        </Group>
                    </Group>

                    <SimpleGrid
                        cols={{ base: 1, xs: 2, lg: 4 }}
                        spacing="lg"
                    >
                        {statistics.map((item) => (
                            <StatCard
                                key={item.key}
                                label={item.label}
                                value={item.value(stats)}
                                icon={item.icon}
                                color={item.color}
                                change={item.change}
                                positive={item.positive}
                            />
                        ))}
                    </SimpleGrid>

                    <Grid gutter="lg">
                        <Grid.Col span={{ base: 12, md: 7, lg: 8 }}>
                            <RecentArticles articles={recentArticles} />
                        </Grid.Col>

                        <Grid.Col span={{ base: 12, md: 5, lg: 4 }}>
                            <Stack gap="lg">
                                <ArticleStatusCard stats={stats} />

                                <ActivityOverview stats={stats} />
                            </Stack>
                        </Grid.Col>
                    </Grid>
                </Stack>
            </Container>
        </>
    );
}
