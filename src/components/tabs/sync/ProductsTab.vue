<template>
    <div class="funnel-tab">
        <div class="field-mapping-section">
            <h3 class="funnel-title">Выберите поле товаров</h3>

            <div class="mapping-container">
                <div class="mapping-headers">
                    <div class="system-header">Битрикс24</div>
                    <div class="mapping-divider"></div>
                    <div class="system-header">1С-Битрикс</div>
                </div>

                <div class="mapping-list">
                    <div
                        v-for="mapping in productStore.state.fieldMappings"
                        :key="mapping.id"
                        class="mapping-row"
                    >
                        <BaseSelect
                            :model-value="mapping.productField"
                            :options="productStore.productFieldOptions"
                            placeholder="Выберите поле"
                            @update:model-value="
                                (value) => updateMapping(mapping.id, 'productField', value)
                            "
                        />

                        <img
                            class="mapping-arrow"
                            src="@/assets/images/match.png"
                            alt="Соответствует"
                        />

                        <BaseSelect
                            :model-value="mapping.orderField"
                            :options="syncStore.orders"
                            placeholder="Выберите поле"
                            @update:model-value="
                                (value) => updateMapping(mapping.id, 'orderField', value)
                            "
                        />
                    </div>
                </div>
            </div>

            <button class="add-mapping-btn" @click="addMapping">Добавить соответствие полей</button>

            <div class="funnel-buttons">
                <BaseButton variant="transparent" @click="$router.push({ name: 'company' })">
                    <img class="back-btn" src="@/assets/images/arrow_left.svg" alt="left_arrow" />
                    Назад
                </BaseButton>
                <BaseButton variant="gray" @click="handleSave"> Сохранить </BaseButton>
                <!-- <BaseButton variant="blue" @click="$router.push({ name: 'contacts' })"> -->
                <!--     Далее -->
                <!-- </BaseButton> -->
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useProductStore, useSyncStore } from '@/stores'
import BaseButton from '@/components/common/BaseButton.vue'
import BaseSelect from '@/components/common/BaseSelect.vue'

const syncStore = useSyncStore()
const productStore = useProductStore()

const updateMapping = (id: number, field: 'productField' | 'orderField', value: string) => {
    productStore.updateFieldMapping(id, field, value)
}

productStore.$subscribe(() => {
    if (productStore.state.fieldMappings.length === 0) {
        productStore.addFieldMapping()
        productStore.addFieldMapping()
    }
})

const addMapping = () => {
    productStore.addFieldMapping()
}

const removeMapping = (id: number) => {
    productStore.removeFieldMapping(id)
}

const handleSave = async () => {
    await syncStore.saveSyncSettings()
}

onMounted(async () => {
    await productStore.fetchProductFields()

    if (productStore.state.fieldMappings.length === 0) {
        productStore.addFieldMapping()
        productStore.addFieldMapping()
    }
})
</script>
