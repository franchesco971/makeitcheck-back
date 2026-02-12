import React, { Component, useState } from "react";
import Project from '../../models/Project';
import ProjectService from '../../services/Project.service';
import { Link, RouteComponentProps, useHistory} from 'react-router-dom'
import authService from '../../services/auth.service';

interface ChildProps extends RouteComponentProps<any>{
    mine: boolean
  }

const List: React.FC<ChildProps> = ({mine}) => {
    const [projects, setProjects] = useState<Project[]>([])
    const currentUser = authService.getCurrentUser()
    const history = useHistory();

    React.useEffect(() => {
        async function init() {
            let projects = []
            if (mine) {
                projects = await ProjectService.getProjects(currentUser?.id.toString(), "", "applicant.id")
            } else {
                projects = await ProjectService.getProjects()
            }
            // const tabProjects = projects.map((project) => {
            //     return {label: event.label, value: event.id, groupBy: "event"}
            // })
            setProjects(projects)
        }
        init()
    }, [mine])

    return (
        <div>
            <div>List</div>
            <div>
            {
                projects.map((project) => (
                    <div key={project.id}>
                        <Link to={'/project/' + project.id}>{project.id} : {project.title} - Statut : {project.status} </Link>
                        <Link to={'/project/update/' + project.id}>Update </Link>
                        <Link to={'/project/' + project.id + "/benefits"}>Prestations </Link>
                    </div>
                ))
            }
            </div>
        </div>
    )
}

export default List