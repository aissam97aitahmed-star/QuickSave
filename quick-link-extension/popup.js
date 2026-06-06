const API_URL = 'https://quicksave.onlinetoolspro.net/api';
const WEB_LOGIN_URL = 'https://quicksave.onlinetoolspro.net/login';
const WEB_REGISTER_URL = 'https://quicksave.onlinetoolspro.net/register';
const WEB_DASHBOARD_URL = 'https://quicksave.onlinetoolspro.net/dashboard';
const emailInput = document.getElementById('email');
const passwordInput = document.getElementById('password');
const titleInput = document.getElementById('title');
const noteInput = document.getElementById('note');
const loginBtn = document.getElementById('loginBtn');
const logoutBtn = document.getElementById('logoutBtn');
const registerBtn = document.getElementById('registerBtn');
const saveBtn = document.getElementById('saveBtn');
const dashboardBtn = document.getElementById('dashboardBtn');
const dashboardPanel = document.getElementById('dashboardPanel');
const loginForm = document.getElementById('loginForm');
const loggedInState = document.getElementById('loggedInState');
const authMessage = document.getElementById('authMessage');
const message = document.getElementById('message');

function setMessage(text, type = '') {
  message.textContent = text;
  message.className = `message${type ? ` ${type}` : ''}`;
}

function setAuthMessage(text, type = '') {
  authMessage.textContent = text;
  authMessage.className = `inline-message${type ? ` ${type}` : ''}`;
  authMessage.classList.toggle('hidden', !text);
}

function toggleAuthView(isLoggedIn) {
  loginForm.classList.toggle('hidden', isLoggedIn);
  loggedInState.classList.toggle('hidden', !isLoggedIn);
  logoutBtn.classList.toggle('hidden', !isLoggedIn);
}

function toggleDashboardPanel(isVisible) {
  dashboardPanel.classList.toggle('hidden', !isVisible);
}

async function populateCurrentTab() {
  const [tab] = await chrome.tabs.query({ active: true, currentWindow: true });

  if (!titleInput.value && tab?.title) {
    titleInput.value = tab.title;
  }

  return tab;
}

async function refreshAuthState() {
  const storage = await chrome.storage.local.get(['token']);
  toggleAuthView(Boolean(storage.token));
}

loginBtn.addEventListener('click', async () => {
  const email = emailInput.value.trim();
  const password = passwordInput.value;

  if (!email || !password) {
    setAuthMessage('Enter your email and password first.', 'error');
    setMessage('', '');
    return;
  }

  loginBtn.disabled = true;
  setAuthMessage('');
  setMessage('Logging in...', 'info');

  try {
    const response = await fetch(`${API_URL}/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ email, password })
    });

    let data = {};

    try {
      data = await response.json();
    } catch (error) {
      data = {};
    }

    if (response.ok && data.token) {
      await chrome.storage.local.set({
        token: data.token,
        user: data.user?.email || email
      });

      passwordInput.value = '';
      toggleAuthView(true);
      setAuthMessage('');
      setMessage('Login successful.', 'success');
      return;
    }

    if (response.status === 401) {
      await chrome.storage.local.remove(['token', 'user']);
      toggleAuthView(false);
      passwordInput.value = '';
      passwordInput.focus();
      setAuthMessage('This account does not exist or the password is incorrect.', 'error');
      setMessage('', '');
      return;
    }

    if (response.status === 422 && data.errors) {
      const firstError = Object.values(data.errors).flat()[0];
      setAuthMessage(firstError || 'Please enter valid login details.', 'error');
      setMessage('', '');
      return;
    }

    setAuthMessage(data.message || 'Login failed. Please try again.', 'error');
    setMessage('', '');
  } catch (error) {
    setAuthMessage('Unable to reach the API.', 'error');
    setMessage('', '');
  } finally {
    loginBtn.disabled = false;
  }
});

logoutBtn.addEventListener('click', async () => {
  await chrome.storage.local.remove(['token', 'user']);
  toggleAuthView(false);
  toggleDashboardPanel(false);
  setAuthMessage('');
  emailInput.focus();
  setMessage('You have been logged out.', 'success');
});

saveBtn.addEventListener('click', async () => {
  const storage = await chrome.storage.local.get('token');
  const token = storage.token;

  if (!token) {
    toggleAuthView(false);
    toggleDashboardPanel(false);
    setMessage('Please login first.', 'error');
    return;
  }

  saveBtn.disabled = true;

  try {
    const tab = await populateCurrentTab();
    const title = titleInput.value.trim() || tab?.title || 'Untitled Page';
    const note = noteInput.value.trim();

    const response = await fetch(`${API_URL}/saved-links`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: JSON.stringify({
        title,
        url: tab?.url,
        note
      })
    });

    let data = {};

    try {
      data = await response.json();
    } catch (error) {
      data = {};
    }

    if (response.ok) {
      noteInput.value = '';
      toggleDashboardPanel(true);
      setMessage(data.message || 'Link saved successfully.', 'success');
      return;
    }

    if (response.status === 401) {
      await chrome.storage.local.remove(['token', 'user']);
      toggleAuthView(false);
      toggleDashboardPanel(false);
      setMessage('Session expired. Please login again.', 'error');
      return;
    }

    if (response.status === 422 && data.errors) {
      toggleDashboardPanel(false);
      const firstError = Object.values(data.errors).flat()[0];
      setMessage(firstError || 'Validation failed.', 'error');
      return;
    }

    toggleDashboardPanel(false);
    setMessage(data.message || 'Error saving link.', 'error');
  } catch (error) {
    toggleDashboardPanel(false);
    setMessage('Unable to save the current page.', 'error');
  } finally {
    saveBtn.disabled = false;
  }
});

dashboardBtn.addEventListener('click', async () => {
  const storage = await chrome.storage.local.get('token');
  const targetUrl = storage.token ? WEB_DASHBOARD_URL : WEB_LOGIN_URL;

  await chrome.tabs.create({ url: targetUrl });
});

registerBtn.addEventListener('click', async () => {
  await chrome.tabs.create({ url: WEB_REGISTER_URL });
});

toggleDashboardPanel(false);
setAuthMessage('');
refreshAuthState();
populateCurrentTab();
