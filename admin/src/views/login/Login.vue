<template>
  <div class="login-page">
    <el-card class="login-card">
      <h2 class="title">SCRM V2 Open</h2>
      <p class="subtitle">企业微信 SCRM 开源版</p>

      <el-form ref="formRef" :model="form" :rules="rules" @submit.prevent="handleLogin">
        <el-form-item prop="username">
          <el-input v-model="form.username" placeholder="账号" size="large" prefix-icon="User" />
        </el-form-item>
        <el-form-item prop="password">
          <el-input
            v-model="form.password"
            type="password"
            placeholder="密码"
            size="large"
            prefix-icon="Lock"
            show-password
            @keyup.enter="handleLogin"
          />
        </el-form-item>
        <el-button
          type="primary"
          size="large"
          :loading="loading"
          style="width: 100%"
          @click="handleLogin"
        >
          登 录
        </el-button>
      </el-form>

      <div class="tips">
        <p>默认账号：<code>admin</code> / <code>admin123</code></p>
        <p class="upgrade">
          🎉 完整版包含 SOP 自动化、AI 接待、群运营、企微对接等 30+ 模块
          <a href="https://scrm.3mw.com.cn" target="_blank">了解 Pro 版</a>
        </p>
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, type FormInstance } from 'element-plus'
import { useUserStore } from '@/stores/user'

const router = useRouter()
const userStore = useUserStore()

const formRef = ref<FormInstance>()
const loading = ref(false)
const form = reactive({ username: 'admin', password: 'admin123' })

const rules = {
  username: [{ required: true, message: '请输入账号', trigger: 'blur' }],
  password: [{ required: true, message: '请输入密码', trigger: 'blur' }],
}

async function handleLogin() {
  if (!formRef.value) return
  await formRef.value.validate(async (valid) => {
    if (!valid) return
    loading.value = true
    try {
      await userStore.login(form)
      ElMessage.success('登录成功')
      router.push('/')
    } catch (e) {
      console.error(e)
    } finally {
      loading.value = false
    }
  })
}
</script>

<style scoped>
.login-page {
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.login-card {
  width: 420px;
  padding: 32px;
  border-radius: 12px;
  box-shadow: 0 12px 48px rgba(0, 0, 0, 0.2);
}
.title {
  text-align: center;
  margin: 0 0 8px 0;
  font-size: 24px;
}
.subtitle {
  text-align: center;
  color: #909399;
  margin: 0 0 32px 0;
  font-size: 13px;
}
.tips {
  margin-top: 24px;
  text-align: center;
  font-size: 12px;
  color: #909399;
  line-height: 1.8;
}
.upgrade { color: #E6A23C; }
.upgrade a { color: #409EFF; text-decoration: none; }
code {
  background: #f5f7fa;
  padding: 2px 6px;
  border-radius: 3px;
  color: #d63384;
}
</style>
