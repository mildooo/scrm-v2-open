<template>
  <div class="page-container">
    <div class="page-header">
      <h2>标签管理</h2>
      <el-button type="primary" @click="handleAdd">
        <el-icon><Plus /></el-icon> 新增标签
      </el-button>
    </div>

    <div class="page-card">
      <el-table v-loading="loading" :data="list" stripe>
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column label="标签名" width="200">
          <template #default="{ row }">
            <el-tag :color="row.color" style="color: #fff">{{ row.name }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column label="颜色" width="120">
          <template #default="{ row }">
            <div :style="{ background: row.color, width: '40px', height: '20px', borderRadius: '4px' }"></div>
          </template>
        </el-table-column>
        <el-table-column prop="sort" label="排序" width="100" />
        <el-table-column prop="create_time" label="创建时间" width="170">
          <template #default="{ row }">
            {{ formatTime(row.create_time) }}
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160">
          <template #default="{ row }">
            <el-button link type="primary" @click="handleEdit(row)">编辑</el-button>
            <el-button link type="danger" @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
    </div>

    <!-- 编辑弹窗 -->
    <el-dialog v-model="dialogVisible" :title="form.id ? '编辑标签' : '新增标签'" width="440px">
      <el-form ref="formRef" :model="form" :rules="rules" label-width="80px">
        <el-form-item label="名称" prop="name">
          <el-input v-model="form.name" maxlength="20" />
        </el-form-item>
        <el-form-item label="颜色">
          <el-color-picker v-model="form.color" />
          <el-select v-model="form.color" placeholder="预设颜色" style="margin-left: 8px">
            <el-option v-for="c in presetColors" :key="c" :value="c">
              <div :style="{ background: c, width: '40px', height: '20px', borderRadius: '4px' }"></div>
            </el-option>
          </el-select>
        </el-form-item>
        <el-form-item label="排序">
          <el-input-number v-model="form.sort" :min="0" :max="999" />
          <span style="margin-left: 8px; color: #909399; font-size: 12px">数字越大越靠前</span>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" :loading="submitting" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance } from 'element-plus'
import { getAllTags, createTag, updateTag, deleteTag, type Tag } from '@/api/tag'

const loading = ref(false)
const submitting = ref(false)
const list = ref<Tag[]>([])
const dialogVisible = ref(false)
const formRef = ref<FormInstance>()

const form = reactive<Partial<Tag>>({ name: '', color: '#409EFF', sort: 0 })
const rules = { name: [{ required: true, message: '请输入标签名', trigger: 'blur' }] }

const presetColors = ['#409EFF', '#67C23A', '#E6A23C', '#F56C6C', '#909399', '#5D4FFF', '#13C2C2', '#722ED1']

function formatTime(ts: number) {
  if (!ts) return '-'
  return new Date(ts * 1000).toLocaleString('zh-CN', { hour12: false })
}

async function loadData() {
  loading.value = true
  try {
    const res = await getAllTags()
    list.value = res.data
  } finally {
    loading.value = false
  }
}

function handleAdd() {
  Object.assign(form, { id: undefined, name: '', color: '#409EFF', sort: 0 })
  dialogVisible.value = true
}

function handleEdit(row: Tag) {
  Object.assign(form, row)
  dialogVisible.value = true
}

async function handleSubmit() {
  if (!formRef.value) return
  await formRef.value.validate(async (valid) => {
    if (!valid) return
    submitting.value = true
    try {
      if (form.id) {
        await updateTag(form.id, form)
        ElMessage.success('更新成功')
      } else {
        await createTag(form)
        ElMessage.success('创建成功')
      }
      dialogVisible.value = false
      loadData()
    } finally {
      submitting.value = false
    }
  })
}

async function handleDelete(row: Tag) {
  await ElMessageBox.confirm(`确定删除标签「${row.name}」？`, '提示', { type: 'warning' })
  await deleteTag(row.id)
  ElMessage.success('已删除')
  loadData()
}

onMounted(loadData)
</script>
