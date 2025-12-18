<template>
    <ModalCentered :Title="$t('Update')" ModalName="scienceUpdate" :isModalFooter="false">
        <div class="row">
            <BaseBox Col="col-xl-12" Title="">
                <!-- 
                <ImageInput
                    :Title="$t('ProfilPhoto')"
                    Name="scienceUpdateImage"
                    @scienceUpdateImage="image = $event, delete this.errors.image"
                    :Validated="errors"
                    :Image="image"
                />
                 -->

                <div class="row">
                    <DefaultInput
                        :Label="$t('name')"
                        Name="name"
                        Type="text"
                        :Validated="errors"
                        :Value="name"
                        @onInput="name = $event, delete this.errors.name"
                    />
                    <DefaultInput
                        :Label="$t('duration')"
                        Name="duration"
                        Type="text"
                        :Validated="errors"
                        :Value="duration"
                        @onInput="duration = $event, delete this.errors.duration"
                    />
                    <DefaultInput
                        :Label="$t('price')"
                        Name="price"
                        Type="text"
                        :Validated="errors"
                        :Value="price"
                        @onInput="price = $event, delete this.errors.price"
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
    scienceUpdate,
    scienceShow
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
            name: '',
            duration: '',
            price: '',
        };
    },
    methods: {
        async show(id) {
            try {
                const response = await scienceShow(id);
                this.item = response.data;
                this.name = response.data.name;
                this.duration = response.data.duration;
                this.price = response.data.price;
            } catch (error) {
                ApiError(this, error);
            }
        },
        save(data) {
            this.item = data;
            this.name = data.name;
            this.duration = data.duration;
            this.price = data.price;
        },
        async update() {
            try {
                this.loader = true;
                let data = {
                    name: this.name,
                    duration: this.duration,
                    price: this.price,
                };

                const response = await scienceUpdate(this.Item.id, data);
                if (response.status) {
                    this.show(response.data.id);
                    Alert('success', this.$t('update'));
                    this.loader = false;
                    this.counterStore.hiddenModal('scienceUpdate');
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