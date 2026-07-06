<template>
  <div class="page-container">
    <div class="page-header">
      <h2>渠道活码</h2>
      <el-button type="primary" @click="handleAdd">
        <el-icon><Plus /></el-icon> 新建活码
      </el-button>
    </div>

    <div class="page-card">
      <el-table v-loading="loading" :data="list" stripe>
        <el-table-column prop="id" label="ID" width="70" />
        <el-table-column prop="name" label="名称" width="150" />
        <el-table-column label="活码" width="200">
          <template #default="{ row }">
            <el-tag>{{ row.code }}</el-tag>
            <el-button link size="small" @click="copyCode(row.code)">复制</el-button>
          </template>
        </el-table-column>
        <el-table-column prop="scan_count" label="扫码数" width="100" align="right" />
        <el-table-column prop="customer_count" label="客户数" width="100" align="right" />
        <el-table-column label="状态" width="100">
          <template #default="{ row }">
            <el-switch :model-value="row.status === 1" @change="(v: boolean) => toggleStatus(row, v)" />
          </template>
        </el-table-column>
        <el-table-column prop="create_time" label="创建时间" width="170">
          <template #default="{ row }">
            {{ formatTime(row.create_time) }}
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160" fixed="right">
          <template #default="{ row }">
            <el-button link type="primary" @click="handleEdit(row)">编辑</el-button>
            <el-button link type="danger" @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <el-pagination
        v-model:current-page="query.page"
        v-model:page-size="query.page_size"
        :total="total"
        layout="total, prev, pager, next"
        style="margin-top: 16px; justify-content: flex-end"
        @current-change="loadData"
      />
    </div>

    <!-- 编辑弹窗 -->
    <el-dialog v-model="dialogVisible" :title="form.id ? '编辑活码' : '新建活码'" width="480px">
      <el-form :model="form" label-width="80px">
        <el-form-item label="名称">
          <el-input v-model="form.name" placeholder="如：抖音渠道A" />
        </el-form-item>
        <el-form-item label="活码">
          <el-input v-model="form.code" placeholder="留空自动生成" />
        </el-form-item>
        <el-form-item label="欢迎语">
          <el-select v-model="form.welcome_id" placeholder="选择欢迎语" clearable style="width: 100%">
            <el-option v-for="w in welcomes" :key="w.id" :label="w.name" :value="w.id" />
          </el-select>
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
import {
  getChannelList,
  createChannel,
  updateChannel,
  deleteChannel,
  type ChannelCode,
} from '@/api/channel'
import { getAllWelcomes, type Welcome } from '@/api/welcome'

const loading = ref(false)
const submitting = ref(false)
const list = ref<ChannelCode[]>([])
const total = ref(0)
const welcomes = ref<Welcome[]>([])
const dialogVisible = ref(false)
const query = reactive({ page: 1, page_size: 20, keyword: '' })
const form = reactive<Partial<ChannelCode>>({ name: '', code: '', welcome_id: 0, status: 1 })

function formatTime(ts: number) {
  if (!ts) return '-'
  return new Date(ts * 1000).toLocaleString('zh-CN', { hour12: false })
}

function copyCode(code: string) {
  navigator.clipboard.writeText(code)
  ElMessage.success('已复制：' + code)
}

async function loadData() {
  loading.value = true
  try {
    const res = await getChannelList(query)
    list.value = res.data.list
    total.value = res.data.total
  } finally {
    loading.value = false
  }
}

function handleAdd() {
  Object.assign(form, { id: undefined, name: '', code: '', welcome_id: 0, status: 1 })
  dialogVisible.value = true
}

function handleEdit(row: ChannelCode) {
  Object.assign(form, row)
  dialogVisible.value = true
}

async function handleSubmit() {
  submitting.value = true
  try {
    if (form.id) {
      await updateChannel(form.id, form)
      ElMessage.success('更新成功')
    } else {
      await createChannel(form)
      ElMessage.success('创建成功')
    }
    dialogVisible.value = false
    loadData()
  } finally {
    submitting.value = false
  }
}

async function toggleStatus(row: ChannelCode, val: boolean) {
  await updateChannel(row.id, { status: val ? 1 : 0 })
  ElMessage.success('已更新')
  loadData()
}

async function handleDelete(row: ChannelCode) {
  await ElMessageBox.confirm(`确定删除活码「${row.name}」？`, '提示', { type: 'warning' })
  await deleteChannel(row.id)
  ElMessage.success('已删除')
  loadData()
}

onMounted(async () => {
  const wRes = await getAllWelcomes()
  welcomes.value = wRes.data
  loadData()
})
</script>
