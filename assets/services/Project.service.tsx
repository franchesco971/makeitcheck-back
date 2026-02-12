import axios, { AxiosResponse } from "axios";
import { API_URL } from "../config";
import Project from "../models/Project";
import authService from "./auth.service";
import benefitService from "./benefit.service";
import UserService from "./User.service";
import utils from "./utils";

class ProjectService {
    public static readonly ITEM_NAME = "projects";

    async getProjects(term: string = "", group: string = "", property: string = "title"): Promise<Project[]> {
        let response = await axios.get(API_URL + ProjectService.ITEM_NAME + utils.addParameters(term, group, property))
        return response.data['hydra:member']
    }

    async getProject(id: string): Promise<Project> {
        let response = await axios.get<Project>(API_URL + ProjectService.ITEM_NAME + '/' + id)
        return response.data
    }

    async postProject(project: Project): Promise<Project> {
        // console.log(project);
        let projectCopy = Object.assign(project, {})
        console.log(projectCopy);
        const eventIri = utils.getColApiRessourceName('event', project.event.id)
        const applicantIri = utils.getColApiRessourceName('user', authService.getCurrentUser()?.id.toString() || '')
        // console.log(project.location?.frenchDepartment);
        const frenchDepartmentIri = utils.getColApiRessourceName('french_department', projectCopy.location?.frenchDepartment?.id || '')
        let locationToPost = {}
        if (projectCopy.location) {
            locationToPost = Object.assign(projectCopy.location, { frenchDepartment: frenchDepartmentIri })
        }

        // console.log(project.benefits);
        let benefitsToPost = benefitService.getBenefitIris(project.benefits ?? [])
        // console.log(benefitsToPost);
        let toPost = Object.assign(projectCopy, { event: eventIri, applicant: applicantIri, location: locationToPost, benefits: benefitsToPost })


        // console.log(toPost);
        return await axios.post<Project>(API_URL + ProjectService.ITEM_NAME, toPost).then(
            (response: AxiosResponse<Project, any>) => {
                return response.data
            },
            (error: AxiosResponse<Project, any>) => {
                // console.log("c une erreur dans login")
                // let { code, message } = error.response.data
                // if (code == "401") {
                // Alert.warning(message)
                // AuthService.logout()
                // console.log(error)
                // console.warn(error.messages)
                // }
                return Promise.reject(error)
            }
        )
        // return response.data
    }

    async putProject(project: Project): Promise<Project> {
        let toPut = this.getProjectToPost(project)

        return await axios.put<Project>(API_URL + ProjectService.ITEM_NAME + '/' + project.id, toPut).then(
            (response: AxiosResponse<Project, any>) => {
                return response.data
            },
            (error: AxiosResponse<Project, any>) => {
                return Promise.reject(error)
            }
        )
    }

    getProjectToPost(project: Project): Project {
        let projectCopy = Object.assign(project, {})
        console.log(projectCopy);
        const eventIri = utils.getColApiRessourceName('event', projectCopy.event.id)
        const applicantIri = utils.getColApiRessourceName('user', authService.getCurrentUser()?.id.toString() || '')
        // console.log(project.location?.frenchDepartment);
        const frenchDepartmentIri = utils.getColApiRessourceName('french_department', projectCopy.location?.frenchDepartment?.id || '')
        let locationToPost = Object.assign(projectCopy.location, { frenchDepartment: frenchDepartmentIri })
        console.log(locationToPost);
        // console.log(project.benefits);
        let benefitsToPost = benefitService.getBenefitIris(projectCopy.benefits ?? [])
        // console.log(benefitsToPost);
        return Object.assign(projectCopy, { event: eventIri, applicant: applicantIri, location: locationToPost, benefits: benefitsToPost })
    }
}

export default new ProjectService;