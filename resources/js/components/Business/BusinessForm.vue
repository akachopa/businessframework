<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';

type Option = { id?: number; value?: string; label?: string; name?: string };

defineProps<{
    action: { action: string; method: 'post' | 'put' | 'patch' | 'delete' };
    industries: { id: number; name: string }[];
    businessTypes: { value: string; label: string }[];
    businessStages: { value: string; label: string }[];
    business?: Record<string, unknown>;
    submitLabel?: string;
}>();
</script>

<template>
    <Form
        v-bind="action"
        class="mx-auto flex max-w-3xl flex-col gap-6"
        v-slot="{ errors, processing }"
    >
        <div class="grid gap-2">
            <Label for="name">Nama bisnis</Label>
            <Input
                id="name"
                name="name"
                required
                :default-value="String(business?.name ?? '')"
            />
            <InputError :message="errors.name" />
        </div>
        <div class="grid gap-2">
            <Label for="industry_id">Industri</Label>
            <select
                id="industry_id"
                name="industry_id"
                required
                class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                :value="business?.industry_id ?? ''"
            >
                <option value="" disabled>Pilih industri</option>
                <option
                    v-for="industry in industries"
                    :key="industry.id"
                    :value="industry.id"
                >
                    {{ industry.name }}
                </option>
            </select>
            <InputError :message="errors.industry_id" />
        </div>
        <div class="grid gap-2">
            <Label for="business_type">Tipe bisnis</Label>
            <select
                id="business_type"
                name="business_type"
                required
                class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                :value="String(business?.business_type ?? '')"
            >
                <option value="" disabled>Pilih tipe</option>
                <option
                    v-for="type in businessTypes"
                    :key="type.value"
                    :value="type.value"
                >
                    {{ type.label }}
                </option>
            </select>
        </div>
        <div class="grid gap-2">
            <Label for="business_stage">Tahap</Label>
            <select
                id="business_stage"
                name="business_stage"
                class="border-input h-9 rounded-md border bg-transparent px-3 text-sm"
                :value="String(business?.business_stage ?? '')"
            >
                <option value="">Opsional</option>
                <option
                    v-for="stage in businessStages"
                    :key="stage.value"
                    :value="stage.value"
                >
                    {{ stage.label }}
                </option>
            </select>
        </div>
        <div class="grid gap-2">
            <Label for="description">Deskripsi</Label>
            <Textarea
                id="description"
                name="description"
                required
                :default-value="String(business?.description ?? '')"
            />
            <InputError :message="errors.description" />
        </div>
        <div class="grid gap-2">
            <Label for="context_target_customers">Target pelanggan</Label>
            <Textarea
                id="context_target_customers"
                name="context[target_customers]"
                required
                :default-value="
                    String(
                        (
                            business?.context as
                                Record<string, string> | undefined
                        )?.target_customers ?? '',
                    )
                "
            />
        </div>
        <div class="grid gap-2">
            <Label for="context_products">Produk / layanan</Label>
            <Textarea
                id="context_products"
                name="context[products]"
                :default-value="
                    String(
                        (
                            business?.context as
                                Record<string, string> | undefined
                        )?.products ?? '',
                    )
                "
            />
        </div>
        <div class="grid gap-2">
            <Label for="context_current_challenges">Tantangan saat ini</Label>
            <Textarea
                id="context_current_challenges"
                name="context[current_challenges]"
                required
                :default-value="
                    String(
                        (
                            business?.context as
                                Record<string, string> | undefined
                        )?.current_challenges ?? '',
                    )
                "
            />
        </div>
        <div class="grid gap-2">
            <Label for="context_current_goals">Tujuan saat ini</Label>
            <Textarea
                id="context_current_goals"
                name="context[current_goals]"
                required
                :default-value="
                    String(
                        (
                            business?.context as
                                Record<string, string> | undefined
                        )?.current_goals ?? '',
                    )
                "
            />
        </div>
        <Button type="submit" :disabled="processing">
            {{ submitLabel ?? 'Simpan' }}
        </Button>
    </Form>
</template>
