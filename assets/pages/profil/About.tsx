import * as React from 'react';
import Job from '../../models/Job';
import User from '../../models/user';

interface AboutProps {
    user: User
    clicked: boolean
    changeHandler: (e: React.ChangeEvent<HTMLInputElement> | React.ChangeEvent<HTMLTextAreaElement>) => void
    changeHandlerSelect: (e: React.ChangeEvent<HTMLSelectElement>) => void
    jobs: Job[]
}
 
const About: React.FunctionComponent<AboutProps> = ({user, clicked, changeHandler, changeHandlerSelect, jobs}) => {
    return (  
        <form method="post">
            <div className="row">
                <div className="col-md-6">
                    <label>User Id</label>
                </div>
                <div className="col-md-6">
                    <p>{user.id}</p>
                </div>
            </div>
            <div className="row">
                <div className="col-md-6">
                    <label>Name</label>
                </div>
                <div className="col-md-6">
                    {clicked
                        ? <>
                            <input type="text" placeholder="Your lastName" name="lastName" value={user.lastName} onChange={e => changeHandler(e)} />
                            <input type="text" placeholder="Your firstName" name="firstName" value={user.firstName} onChange={e => changeHandler(e)} />
                        </>
                        : <p>{user.lastName} {user.firstName}</p>
                    }
                </div>
            </div>
            <div className="row">
                <div className="col-md-6">
                    <label>Email</label>
                </div>
                <div className="col-md-6">
                    {clicked
                        ? <input placeholder="Your email" name="email" value={user.email} onChange={e => changeHandler(e)} />
                        : <p>{user.email}</p>
                    }
                </div>
            </div>
            <div className="row">
                <div className="col-md-6">
                    <label>Phone</label>
                </div>
                <div className="col-md-6">
                    {clicked
                        ? <input placeholder="Your phone number" name="phoneNumber" value={user.phoneNumber} onChange={e => changeHandler(e)} />
                        : <p>{user.phoneNumber}</p>
                    }
                </div>
            </div>
            <div className="row">
                <div className="col-md-6">
                    <label>Description</label>
                </div>
                <div className="col-md-6">
                    {clicked
                        ? <textarea disabled placeholder="Your description" name="description" value={user.description} onChange={e => changeHandler(e)} >{user.description}</textarea>
                        : <p>{user.description}</p>
                    }
                </div>
            </div>
            <div className="row">
                <div className="col-md-6">
                    <label>Profession</label>
                </div>
                <div className="col-md-6">
                    {clicked  ?
                        jobs.length && user.job ? <>
                            <select name="job" value={user.job.id} onChange={e => changeHandlerSelect(e)}>
                                {jobs.map((job) => (<option key={job.id} value={job.id}>{job.label}</option>))}
                            </select>
                        </>
                            : <p>No jobs</p>
                        : user.job ? <p>{user.job.label}</p> : <p>No job</p>
                    }
                </div>
            </div>

            <div className="row">
                <div><h3>Prestations</h3></div>
                <table className="table">
                    <thead>
                        <tr><th>Prestation</th><th>Cout horaire</th><th>Cout journalier</th><th></th></tr>
                    </thead>
                    <tbody>
                    {user.rates && user.rates.map((rate) => (
                        <tr key={rate.id}>
                            <th>{rate.benefit.label}</th><td>{rate.hourRate}€</td><td>{rate.dayRate}€</td><td><button>Action</button></td>
                        </tr>                                            
                    ))}
                    </tbody>
                </table>
            </div>
        </form>
    );
}
 
export default About;