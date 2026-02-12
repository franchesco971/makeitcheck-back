import axios from 'axios';
import { API_URL } from '../config';
import Job from '../models/Job';

class JobService {
  public static readonly ITEM_NAME = "jobs";

  async getJobs() {
    let localResponse = this.getLocalJobs()
    if (localResponse) {
      return localResponse
    }

    let response = await axios.get(API_URL + JobService.ITEM_NAME)
    let jobs = response.data['hydra:member']
    this.setJobs(jobs)
    return jobs
  }

  setJobs(jobs: Job[]) {
    localStorage.setItem(JobService.ITEM_NAME, JSON.stringify(jobs))
  }

  getLocalJobs() : Job[] | null {
    return JSON.parse(localStorage.getItem(JobService.ITEM_NAME) || 'null')
  }
}

export default new JobService();