import axios, { AxiosResponse } from 'axios'
// import qs from 'qs'
import authHeader from '../services/auth-header'
//const authHeader = require('../services/auth-header')
// import { useState } from "react";
import { Alert } from 'rsuite';
import authService from './auth.service';
import { API_URL, backEndUrl } from '../config'

// let isLoggedIn = false;
// const [isLoggedIn, setIsLoggedIn] = useState(false);

/**
 *
 * parse error response
 */
function parseError ({message, violations}: {message: any, violations: any}) {
  // error
  // console.log("parseError")
  // console.log(messages)
  let messages: string[] = [];

  if (message) {
    if (message instanceof Array) {
      messages = message
      // return Promise.reject({ messages: message })
    } else {
      // console.log(messages)
      // console.log("parseError")
      // return Promise.reject({ messages: [message] })
      messages = [message]
    }
    
  }

  return Promise.reject({ messages, violations })
  // return Promise.reject({ messages: ['エラーが発生しました'] })
}

/**
 * parse response
 */
function parseBody (response: AxiosResponse<any>) {
//  if (response.status === 200 && response.data.status.code === 200) { // - if use custom status code
  if (response.status === 200) {    
    return response.data
  } else {
    return parseError(response.data.messages)
  }
}

/**
 * axios instance
 */
const http = axios.create({
  baseURL: backEndUrl,
  paramsSerializer: function (params) {
    // return qs.stringify(params, { indices: false })
    return JSON.stringify(params)
  }
})

// request header
http.interceptors.request.use(config => {
  // Do something before request is sent

  // api tokenなどを利用してheaderに載せる場合
  // const apiToken = sessionStorage.getItem('token')
  // config.headers = { 'Custom-Header-IF-Exist': apiToken }
  // console.log(config)
  const { origin } = new URL(config.url ?? '');
  let customOrigin = origin + "/";
//   console.log(origin)
  const allowedOrigins = [backEndUrl];
  // const token = authHeader();
  const token = authService.getToken()
  // console.log(allowedOrigins, customOrigin, token)
  // console.log( config.headers)
  if (allowedOrigins.includes(customOrigin) && token) {
    // setIsLoggedIn(true)
    // isLoggedIn = true;
    // console.log(isLoggedIn)
    if(config && config.headers)
    config.headers.authorization = token;
  }
  // console.log( config.headers)

  return config
}, error => {
  return Promise.reject(error)
})

// response parse
http.interceptors.response.use((response) => {
  // console.log(parseBody(response))
  return parseBody(response)
  // console.log(response)
  // return response
}, (error) => {
    // console.log(error)
    console.log(error.response)
    // let code = error.code
    let { code, message } = error.response.data
    // console.warn(code)
    if (code == "401" && message == "Expired JWT Token") {
      // console.log("logout")
      // Alert.warning(message)
      authService.logout()
    }
  console.warn('Error status', error.response.status)
  // return Promise.reject(error)
  if (error.response) {
    // return parseError(error.response.data)
    // console.log(error.response)
    return parseError(error.response.data)
  } else {
    return Promise.reject(error.response)
  }
})

// console.log(isLoggedIn)

// export { isLoggedIn }

export default http