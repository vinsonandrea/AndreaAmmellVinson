import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/app-layout';
import { Head, Link, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';

type Cabinet = { cabinet_code: string; cabinet_type?: string; fault_location: string };

export default function FiberCabinetForm({
    cabinet,
}: {
    cabinet?: Cabinet;
}) {
    const { data, setData, post, put, processing, errors } = useForm({
        cabinet_code: cabinet?.cabinet_code ?? '',
        cabinet_type: cabinet?.cabinet_type ?? '',
        fault_location: cabinet?.fault_location ?? '',
    });
    function submit(event: FormEvent) {
        event.preventDefault();
        if (cabinet) {
            put(`/fiber-cabinets/${cabinet.cabinet_code}`);
        } else {
            post('/fiber-cabinets');
        }
    }

    return (
        <AppLayout breadcrumbs={[{ title: 'Fiber Cabinets', href: '/fiber-cabinets' }, { title: cabinet ? 'Edit' : 'Create', href: '#' }]}>
            <Head title={cabinet ? 'Edit fiber cabinet' : 'Create fiber cabinet'} />
            <form onSubmit={submit} className="mx-auto max-w-xl space-y-5 rounded-xl border p-6">
                <div><h1 className="text-2xl font-semibold">{cabinet ? 'Edit fiber cabinet' : 'Create fiber cabinet'}</h1></div>
                <div className="space-y-2"><Label htmlFor="cabinet_code">Cabinet code</Label><Input id="cabinet_code" placeholder="e.g. FC-MNL-001" value={data.cabinet_code} onChange={(e) => setData('cabinet_code', e.target.value.toUpperCase())} /><p className="text-sm text-destructive">{errors.cabinet_code}</p></div>
                <div className="space-y-2">
                    <Label htmlFor="cabinet_type">Cabinet type</Label>
                    <Input
                        id="cabinet_type"
                        value={data.cabinet_type}
                        onChange={(e) => setData('cabinet_type', e.target.value)}
                        placeholder="Enter cabinet type"
                    />
                    <p className="text-sm text-destructive">{errors.cabinet_type}</p>
                </div>
                <div className="space-y-2">
                    <Label htmlFor="fault_location">Fault location</Label>
                    <Input
                        id="fault_location"
                        value={data.fault_location}
                        onChange={(e) => setData('fault_location', e.target.value)}
                        placeholder="Enter fault location"
                    />
                    <p className="text-sm text-destructive">{errors.fault_location}</p>
                </div>
                <div className="flex gap-2"><Button disabled={processing}>{cabinet ? 'Update cabinet' : 'Create cabinet'}</Button><Button variant="outline" type="button" asChild><Link href="/fiber-cabinets">Cancel</Link></Button></div>
            </form>
        </AppLayout>
    );
}
