import * as React from 'react';
import { RouteComponentProps } from 'react-router';
import User from '../../models/user';


interface ProjectsProps {
    user: User
}
 
const Projects: React.FunctionComponent<ProjectsProps> = ({user}) => {
    return (  
        <div className="row">
                <h3>Projets</h3>
                <table className="table">
                    <thead>
                        <tr><th>Evenement</th><th>Date de début</th><th>Statut</th><th></th></tr>
                    </thead>
                    <tbody>
                        {user.projects.map(
                            (project) => (
                                <tr key={project.id}>
                                    <td>{project.event.label}</td>
                                    <td>{project.startDate}</td>
                                    <td>{project.status}</td>
                                    <td><input type="submit" name="valider" value="Valider" /></td>
                                </tr>
                            )
                        )}                      
                    </tbody>
                </table>
            </div>
    )
}
 
export default Projects;