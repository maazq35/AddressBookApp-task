<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    address: Object,
});

const form = useForm({
    title: props.address.title,
    name: props.address.name,
    number: props.address.number,
    address_line_1: props.address.address_line_1,
    address_line_2: props.address.address_line_2,
    address_line_3: props.address.address_line_3,
    pincode: props.address.pincode,
    city: props.address.city,
    state: props.address.state,
    country: props.address.country,
});

const submit = () => {
    form.patch(route('addresses.update', props.address.id));
};
</script>

<template>
    <Head title="Edit Address" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Address</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit">
                            <div>
                                <InputLabel for="title" value="Title" />
                                <TextInput id="title" type="text" class="mt-1 block w-full" v-model="form.title" required autofocus />
                                <InputError class="mt-2" :message="form.errors.title" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="name" value="Name" />
                                <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required />
                                <InputError class="mt-2" :message="form.errors.name" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="number" value="Number" />
                                <TextInput id="number" type="text" class="mt-1 block w-full" v-model="form.number" required />
                                <InputError class="mt-2" :message="form.errors.number" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="address_line_1" value="Address Line 1" />
                                <TextInput id="address_line_1" type="text" class="mt-1 block w-full" v-model="form.address_line_1" required />
                                <InputError class="mt-2" :message="form.errors.address_line_1" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="address_line_2" value="Address Line 2" />
                                <TextInput id="address_line_2" type="text" class="mt-1 block w-full" v-model="form.address_line_2" />
                                <InputError class="mt-2" :message="form.errors.address_line_2" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="address_line_3" value="Address Line 3" />
                                <TextInput id="address_line_3" type="text" class="mt-1 block w-full" v-model="form.address_line_3" />
                                <InputError class="mt-2" :message="form.errors.address_line_3" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="pincode" value="Pincode" />
                                <TextInput id="pincode" type="text" class="mt-1 block w-full" v-model="form.pincode" required />
                                <InputError class="mt-2" :message="form.errors.pincode" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="city" value="City" />
                                <TextInput id="city" type="text" class="mt-1 block w-full" v-model="form.city" required />
                                <InputError class="mt-2" :message="form.errors.city" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="state" value="State" />
                                <TextInput id="state" type="text" class="mt-1 block w-full" v-model="form.state" required />
                                <InputError class="mt-2" :message="form.errors.state" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="country" value="Country" />
                                <TextInput id="country" type="text" class="mt-1 block w-full" v-model="form.country" required />
                                <InputError class="mt-2" :message="form.errors.country" />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <PrimaryButton class="ml-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Update
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
