<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';

// Define the prop type for addresses
const props = defineProps<{
    addresses: Array<{
        id: number;
        title: string;
        name: string;
        number: string;
        address_line_1: string;
        address_line_2?: string;
        address_line_3?: string;
        pincode: string;
        city: string;
        state: string;
        country: string;
        is_default_from: boolean;
        is_default_to: boolean;
    }>;
}>();

const deleteForm = useForm({});
const setDefaultFromForm = useForm({});
const setDefaultToForm = useForm({});

function deleteAddress(id: number) {
    if (confirm('Are you sure you want to delete this address?')) {
        deleteForm.delete(route('addresses.destroy', id));
    }
}

function setDefaultFrom(id: number) {
    setDefaultFromForm.patch(route('addresses.setDefaultFrom', id));
}

function setDefaultTo(id: number) {
    setDefaultToForm.patch(route('addresses.setDefaultTo', id));
}
</script>

<template>
    <Head title="Addresses" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Addresses</h2>
                <Link :href="route('addresses.create')">
                    <PrimaryButton>Create Address</PrimaryButton>
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div v-if="props.addresses.length > 0" class="overflow-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Title</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Name</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Number</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Address</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Pincode</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">City</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">State</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Country</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Defaults</th>
                                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="address in props.addresses" :key="address.id" class="hover:bg-gray-50">
                                        <td class="px-4 py-2">{{ address.title }}</td>
                                        <td class="px-4 py-2">{{ address.name }}</td>
                                        <td class="px-4 py-2">{{ address.number }}</td>
                                        <td class="px-4 py-2">
                                            {{ address.address_line_1 }}
                                            <br v-if="address.address_line_2 || address.address_line_3" />
                                            <span v-if="address.address_line_2">{{ address.address_line_2 }}<br /></span>
                                            <span v-if="address.address_line_3">{{ address.address_line_3 }}</span>
                                        </td>
                                        <td class="px-4 py-2">{{ address.pincode }}</td>
                                        <td class="px-4 py-2">{{ address.city }}</td>
                                        <td class="px-4 py-2">{{ address.state }}</td>
                                        <td class="px-4 py-2">{{ address.country }}</td>
                                        <td class="px-4 py-2">
                                            <div class="flex flex-col gap-1">
                                                <span v-if="address.is_default_from" class="text-green-600 font-bold">From</span>
                                                <span v-if="address.is_default_to" class="text-blue-600 font-bold">To</span>

                                                <SecondaryButton
                                                    v-if="!address.is_default_from"
                                                    @click="setDefaultFrom(address.id)"
                                                >
                                                    Set From
                                                </SecondaryButton>

                                                <SecondaryButton
                                                    v-if="!address.is_default_to"
                                                    @click="setDefaultTo(address.id)"
                                                >
                                                    Set To
                                                </SecondaryButton>
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 space-x-1">
                                            <Link :href="route('addresses.edit', address.id)">
                                                <PrimaryButton>Edit</PrimaryButton>
                                            </Link>
                                            <DangerButton @click="deleteAddress(address.id)">Delete</DangerButton>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-else class="text-gray-500">
                            No addresses found.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
