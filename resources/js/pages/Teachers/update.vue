<template>
    <ModalCentered :Title="$t('Update')" ModalName="teacherUpdate" :isModalFooter="false">
        <div class="row">
            <BaseBox Col="col-xl-12" Title="">
                <!-- 
                <ImageInput
                    :Title="$t('ProfilPhoto')"
                    Name="teacherUpdateImage"
                    @teacherUpdateImage="image = $event, delete this.errors.image"
                    :Validated="errors"
                    :Image="image"
                />
                 -->

                <div class="row">
                    <DefaultInput
                        :Label="$t('first_name')"
                        Name="first_name"
                        Type="text"
                        :Validated="errors"
                        :Value="first_name"
                        @onInput="first_name = $event, delete this.errors.first_name"
                    />
                    <DefaultInput
                        :Label="$t('last_name')"
                        Name="last_name"
                        Type="text"
                        :Validated="errors"
                        :Value="last_name"
                        @onInput="last_name = $event, delete this.errors.last_name"
                    />
                    <DefaultInput
                        :Label="$t('phone')"
                        Name="phone"
                        Type="text"
                        :Validated="errors"
                        :Value="phone"
                        @onInput="phone = $event, delete this.errors.phone"
                    />
                    <DefaultInput
                        :Label="$t('age')"
                        Name="age"
                        Type="number"
                        :Validated="errors"
                        :Value="age"
                        @onInput="age = $event, delete this.errors.age"
                    />
                </div>
            </BaseBox>

            <BtnBox>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ $t('Close') }}</button>&nbsp;&nbsp;
                <PrimaryBtn :Loader="loader" @onButton="update()">{{ $t('Save') }}</PrimaryBtn>
            </BtnBox>
        </div>
    </ModalCentered>
</template>

<script>
import Page from "@/components/layout/Page.vue";
import { ApiError, Alert } from "@/helpers/Config.js";
import DefaultInput from "@/ui-components/Forms/DefaultInput.vue";
import {
    teacherUpdate,
    teacherShow
} from "@/helpers/api.js";
import PrimaryButton from "@/components/all/PrimaryButton.vue";
import { useConterStore } from "@/store/counter.js";
import ModalCentered from "@/components/all/ModalCentered.vue";
import BtnBox from "@/components/all/BtnBox.vue";
import PrimaryBtn from "@/components/all/PrimaryBtn.vue";
import DefaultSelect from "@/ui-components/Forms/DefaultSelect.vue";
import ImageInput from "@/components/all/ImageInput.vue";

export default {
    components: {
        ImageInput,
        DefaultSelect,
        PrimaryBtn,
        BtnBox,
        ModalCentered,
        PrimaryButton,
        DefaultInput,
        Page
    },
    setup() {
        const counterStore = useConterStore();
        return { counterStore };
    },
    props: {
        Item: Object
    },
    data() {
        return {
            items: [],
            item: [],
            paginateCount: 10,
            column: 'id',
            type: 'desc',
            errors: [],
            loader: false,
            image: '',
            first_name: '',
            last_name: '',
            phone: '',
            age: '',
        };
    },
    methods: {
        async show(id) {
            try {
                const response = await teacherShow(id);
                this.item = response.data;
                this.first_name = response.data.first_name;
                this.last_name = response.data.last_name;
                this.phone = response.data.phone;
                this.age = response.data.age;
            } catch (error) {
                ApiError(this, error);
            }
        },
        save(data) {
            this.item = data;
            this.first_name = data.first_name;
            this.last_name = data.last_name;
            this.phone = data.phone;
            this.age = data.age;
        },
        async update() {
            try {
                this.loader = true;
                let data = {
                    first_name: this.first_name,
                    last_name: this.last_name,
                    phone: this.phone,
                    age: this.age,
                };

                const response = await teacherUpdate(this.Item.id, data);
                if (response.status) {
                    this.show(response.data.id);
                    Alert('success', this.$t('update'));
                    this.loader = false;
                    this.counterStore.hiddenModal('teacherUpdate');
                    this.$emit('onUpdate', true);
                    return true;
                }
                this.errors = response.errors;
                Alert('error', this.$t('formError'));
                this.loader = false;
                return false;
            } catch (error) {
                ApiError(this, error);
                this.loader = false;
                return false;
            }
        }
    },
    watch: {
        Item() {
            this.save(this.Item);
        }
    }
}
</script>

<style scoped>
</style>