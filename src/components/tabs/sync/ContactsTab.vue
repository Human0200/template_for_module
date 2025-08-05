<template>
    <div class="funnel-tab">
        <div class="field-mapping-section">
            <h3 class="funnel-title">Выберите поле контактов</h3>

            <div class="mapping-container">
                <div class="mapping-headers">
                    <div class="system-header">Битрикс24</div>
                    <div class="mapping-divider"></div>
                    <div class="system-header">1С-Битрикс</div>
                </div>

                <div class="mapping-list">
                    <div
                        v-for="mapping in contactStore.state.fieldMappings"
                        :key="mapping.id"
                        class="mapping-row"
                    >
                        <BaseSelect
                            :model-value="mapping.contactField"
                            :options="contactStore.contactFieldOptions"
                            placeholder="Выберите поле"
                            @update:model-value="
                                (value) => updateMapping(mapping.id, 'contactField', value)
                            "
                        />

                        <img
                            class="mapping-arrow"
                            src="@/assets/images/match.png"
                            alt="Соответствует"
                        />

                        <BaseSelect
                            :model-value="mapping.userField"
                            :options="syncStore.users"
                            placeholder="Выберите поле"
                            @update:model-value="
                                (value) => updateMapping(mapping.id, 'userField', value)
                            "
                        />
                    </div>
                </div>
            </div>

            <button class="add-mapping-btn" @click="addMapping">Добавить соответствие полей</button>

            <div class="funnel-buttons">
                <BaseButton variant="transparent" @click="$router.push({ name: 'deals' })">
                    <img class="back-btn" src="@/assets/images/arrow_left.svg" alt="left_arrow" />
                    Назад
                </BaseButton>
                <BaseButton variant="gray" @click="handleSave"> Сохранить </BaseButton>
                <BaseButton variant="blue" @click="$router.push({ name: 'company' })">
                    Далее
                </BaseButton>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useContactStore, useSyncStore } from '@/stores'
import BaseButton from '@/components/common/BaseButton.vue'
import BaseSelect from '@/components/common/BaseSelect.vue'

const contactStore = useContactStore()
const syncStore = useSyncStore()

const updateMapping = (id: number, field: 'contactField' | 'userField', value: string) => {
    contactStore.updateFieldMapping(id, field, value)
}

contactStore.$subscribe(() => {
    if (contactStore.state.fieldMappings.length === 0) {
        contactStore.addFieldMapping()
        contactStore.addFieldMapping()
    }
})

const addMapping = () => {
    contactStore.addFieldMapping()
}

const removeMapping = (id: number) => {
    contactStore.removeFieldMapping(id)
}

const handleSave = async () => {
    await syncStore.saveSyncSettings()
}

onMounted(async () => {
    await contactStore.fetchContactFields()

    if (contactStore.state.fieldMappings.length === 0) {
        contactStore.addFieldMapping()
        contactStore.addFieldMapping()
    }
})
</script>
