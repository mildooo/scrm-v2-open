<template>
  <div class="page-container">
    <div class="page-header">
      <h2>欢迎语</h2>
      <el-button type="primary" @click="handleAdd">
        <el-icon><Plus /></el-icon> 新增欢迎语
      </el-button>
    </div>

    <div class="page-card">
      <el-table v-loading="loading" :data="list" stripe>
        <el-table-column prop="id" label="ID" width="70" />
        <el-table-column prop="name" label="名称" width="160" />
        <el-table-column prop="content" label="内容" show-overflow-tooltip />
        <el-table-column label="触发类型" width="120">
          <template #default="{ row }">
            <el-tag size="small">{{ triggerMap[row.trigger_type] }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="priority" label="优先级" width="100" align="center" />
        <el-table-column label="状态" width="100">
          <template #default="{ row }">
            <el-switch :model-value="row.status === 1" @change="(v: boolean) => toggleStatus(row, v)" />
          </template>
        </el-table-column>
        <el-table-column prop="send_count" label="发送数" width="100" align="right" />
        <el-table-column label="操作" width="160" fixed="right">
          <template #default="{ row }">
            <el-button link type="primary" @click="handleEdit(row)">编辑</el-button>
            <el-button link type="danger" @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
    </div>

    <!-- 编辑弹窗 -->
    <el-dialog v-model="dialogVisible" :title="form.id ? '编辑欢迎语' : '新增欢迎语'" width="540px">
      <el-form :model="form" label-width="100px">
        <el-form-item label="名称">
          <el-input v-model="form.name" placeholder="如：新客优惠" />
        </el-form-item>
        <el-form-item label="触发类型">
          <el-radio-group v-model="form.trigger_type">
            <el-radio :value="1">客户添加</el-radio>
            <el-radio :value="2">渠道活码</el-radio>
          </el-radio-group>
        </el-form-item>
        <el-form-item label="内容">
          <el-input v-model="form.content" type="textarea" :rows="5" maxlength="500" show-word-limit />
        </el-form-item>
        <el-form-item label="优先级">
          <el-input-number v-model="form.priority" :min="0" :max="999" />
          <span style="margin-left: 8px; color: #909399; font-size: 12px">数字越大越优先</span>
        </el-form-item>
        <el-form-item label="状态">
          <el-radio-group v-model="form.status">
            <el-radio :value="1">启用</el-radio>
            <el-radio :value="0">禁用</el-radio>
          </el-radio-group>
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
import { ElMessage, ElMessageBox } from 'element-plus'
import { getAllWelcomes, createWelcome, updateWelcome, deleteWelcome, type Welcome } from '@/api/welcome'

const loading = ref(false)
const submitting = ref(false)
const list = ref<Welcome[]>([])
const dialogVisible = ref(false)

const form = reactive<Partial<Welcome>>({
  name: '',
  content: '',
  trigger_type: 1,
  priority: 0,
  status: 1,
})

const triggerMap: Record<number, string> = { 1: '客户添加', 2: '渠道活码' }

async function loadData() {
  loading.value = true
  try {
    const res = await getAllWelcomes()
    list.value = res.data
  } finally {
    loading.value = false
  }
}

function handleAdd() {
  Object.assign(form, { id: undefined, name: '', content: '', trigger_type: 1, priority: 0, status: 1 })
  dialogVisible.value = true
}

function handleEdit(row: Welcome) {
  Object.assign(form, row)
  dialogVisible.value = true
}

async function handleSubmit() {
  submitting.value = true
  try {
    if (form.id) {
      await updateWelcome(form.id, form)
      ElMessage.success('更新成功')
    } else {
      await createWelcome(form)
      ElMessage.success('创建成功')
    }
    dialogVisible.value = false
    loadData()
  } finally {
    submitting.value = false
  }
}

async function toggleStatus(row: Welcome, val: boolean) {
  await updateWelcome(row.id, { status: val ? 1 : 0 })
  ElMessage.success('已更新')
  loadData()
}

async function handleDelete(row: Welcome) {
  await ElMessageBox.confirm(`确定删除欢迎语「${row.name}」？`, '提示', { type: 'warning' })
  await deleteWelcome(row.id)
  ElMessage.success('已删除')
  loadData()
}

onMounted(loadData)
</script>
