interface HeadingProps {
    title?: string;
    description?: string;
    children?: React.ReactNode;
}

export function Heading({ title, description, children }: HeadingProps) {
    return (
        <div className="mb-8 space-y-0.5">
            <h2 className="text-xl font-semibold tracking-tight">{title || children}</h2>
            {description && <p className="text-sm text-muted-foreground">{description}</p>}
        </div>
    );
}

// Keep default export for backward compatibility
export default function HeadingDefault({ title, description }: { title: string; description?: string }) {
    return <Heading title={title} description={description} />;
}
